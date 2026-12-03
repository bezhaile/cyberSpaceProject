<?php

namespace Tests\Feature;

use App\Academic\DataProtection\Anonymization;
use App\Academic\DataProtection\LabDataset;
use App\Academic\DataProtection\Masking;
use App\Academic\DataProtection\Obfuscation;
use App\Academic\DataProtection\Tokenization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia as Assert;
use PDO;
use Tests\TestCase;

final class AcademicDataProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_dataset_and_protection_services(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec('PRAGMA foreign_keys = ON');
        $dataset = new LabDataset;
        $vault = new Tokenization;
        $dataset->seed($db, $vault);
        $dataset->seed($db, $vault);

        $this->assertSame(50, (int) $db->query('SELECT COUNT(*) FROM customers')->fetchColumn());
        $rows = $db->query('SELECT * FROM transactions')->fetchAll(PDO::FETCH_ASSOC);
        $this->assertCount(100, $rows);
        $tokens = array_unique(array_column($rows, 'token'));
        $this->assertCount(50, $tokens);
        foreach ($tokens as $token) {
            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $token);
        }
        $this->assertSame('LAB-ACCOUNT-0001', $vault->resolve($db, $rows[0]['token']));
        $this->assertNull($vault->resolve($db, str_repeat('0', 64)));
        $this->assertArrayNotHasKey('account', $rows[0]);

        $mask = new Masking;
        $this->assertSame('**********', $mask->apply('1234567890', false));
        $this->assertSame('******7890', $mask->apply('1234567890', true));
        $this->assertSame('****', $mask->apply('1234', true));

        $this->assertSame('B*** H****', $mask->preview('full_name', 'Beza Haile', true));
        $this->assertSame("É***** O'N***", $mask->preview('full_name', "Élodie O'Neil", true));
        $this->assertSame('b***@example.com', $mask->preview('email', 'beza@example.com', true));
        $this->assertSame('é***@example.com', $mask->preview('email', 'élodie@example.com', true));
        $this->assertSame('****', $mask->apply('éabc', true));
        $this->assertSame('', $mask->apply('', true));

        $obfuscation = new Obfuscation;
        $this->assertSame('Qrzb Phfgbzre 1', $obfuscation->apply('Demo Customer 1'));
        $this->assertSame('Demo Customer 1', $obfuscation->apply('Qrzb Phfgbzre 1'));

        $anonymization = new Anonymization;
        $this->assertSame(['month', 'currency', 'amount_band'], array_keys($anonymization->generalize($rows[0])));
        $this->assertSame([], $anonymization->aggregate([$rows[0]]));
        $this->assertSame(100, array_sum(array_column($anonymization->aggregate($rows), 'count')));
    }

    public function test_route_requires_eligible_environment_and_role(): void
    {
        $path = '/academic/data-protection';
        config(['academic-data-protection.enabled' => false]);
        $this->get($path)->assertNotFound();

        config(['academic-data-protection.enabled' => true]);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])->get($path)->assertNotFound();
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get($path)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->get($path.'?resolve='.str_repeat('0', 64))->assertForbidden();
        $this->actingAs(User::factory()->create(['is_lab_instructor' => true]))
            ->get($path.'?resolve=invalid')->assertBadRequest();
        $this->app->instance('env', 'production');
        $this->get($path)->assertNotFound();
    }

    public function test_dashboard_only_resolves_tokens_for_instructors(): void
    {
        $storage = sys_get_temp_dir().DIRECTORY_SEPARATOR.'cyberspace-lab-'.bin2hex(random_bytes(12));
        $originalStorage = $this->app->storagePath();
        $this->app->useStoragePath($storage);
        File::ensureDirectoryExists($storage.'/app/private', 0700);
        File::ensureDirectoryExists($storage.'/views', 0700);
        config([
            'view.compiled' => $storage.'/views',
            'academic-data-protection.enabled' => true,
        ]);

        try {
            $dataset = new LabDataset;
            $db = $dataset->open();
            $dataset->seed($db, new Tokenization);
            $token = $db->query("SELECT token FROM token_vault WHERE account = 'LAB-ACCOUNT-0001'")->fetchColumn();
            $db = null;

            $path = '/academic/data-protection';
            $this->actingAs(User::factory()->create());

            $response = $this->get($path)->assertOk();
            $response->assertInertia(fn (Assert $page) => $page
                ->component('Academic/DataProtection')
                ->where('mode', 'masking')
                ->where('privileged', false)
                ->where('customerCount', 50)
                ->where('transactionCount', 100)
                ->has('customers', 50)
                ->has('transactions', 0)
                ->where('maskingPreview.original', null)
                ->where('maskingPreview.partial', '************0001')
                ->where('customers.0.account', '************0001')
                ->where('customers.0.email', 'c***@example.invalid')
                ->where('customers.0.phone', '+*-***-***-0101')
                ->where('customers.0.full_name', 'D*** C******* 1')
                ->where('maskingPreview.full', '****************'));
            $response->assertDontSee('LAB-ACCOUNT-0001');

            $response = $this->get($path.'?technique=anonymization')->assertOk();
            $response->assertInertia(fn (Assert $page) => $page
                ->where('mode', 'anonymization')
                ->where('privileged', false)
                ->where('customerCount', 50)
                ->where('transactionCount', 100)
                ->has('customers', 0)
                ->has('transactions', 0)
                ->where('anonymizationPreview.source', null));
            $response->assertDontSee('customer1@example.invalid');
            $response->assertDontSee($token);

            $this->get($path.'?technique=obfuscation')->assertOk()->assertSee('Qrzb Phfgbzre 1');

            $resolution = $path.'?technique=tokenization&resolve='.$token;
            $this->get($resolution)->assertForbidden()->assertDontSee('LAB-ACCOUNT-0001');

            $response = $this->actingAs(User::factory()->create(['is_lab_instructor' => true]))->get($resolution)->assertOk();
            $response->assertInertia(fn (Assert $page) => $page
                ->where('mode', 'tokenization')
                ->where('privileged', true)
                ->where('tokenizationPreview.resolved', 'LAB-ACCOUNT-0001'));
        } finally {
            $this->app->useStoragePath($originalStorage);
            File::deleteDirectory($storage);
        }
    }

    public function test_generated_instructor_can_sign_in_and_recreation_preserves_the_account(): void
    {
        config(['academic-data-protection.enabled' => true]);
        $command = 'academic:data-protection-instructor';
        $this->assertSame(1, Artisan::call($command));
        $this->assertDatabaseMissing('users', ['email' => 'instructor@cyberspace.test']);

        $this->app->instance('env', 'local');
        $this->assertSame(0, Artisan::call($command));
        $this->assertSame(1, preg_match('/Password: ([a-f0-9]{48})/', Artisan::output(), $credentials));
        $instructor = User::where('email', 'instructor@cyberspace.test')->sole();
        $this->assertTrue($instructor->is_lab_instructor);
        $this->assertTrue($instructor->hasVerifiedEmail());
        $this->assertSame(1, Artisan::call($command));

        $this->app->instance('env', 'testing');
        $labUrl = route('academic.data-protection');
        $this->get($labUrl)->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'email' => $instructor->email,
            'password' => $credentials[1],
        ])->assertRedirect($labUrl);

        $this->assertAuthenticatedAs($instructor);
    }
}
