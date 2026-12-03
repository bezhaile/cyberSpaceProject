<?php

namespace App\Academic\DataProtection;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

final class LabController
{
    public function __invoke(
        Request $request,
        LabDataset $dataset,
        Masking $masking,
        Obfuscation $obfuscation,
        Anonymization $anonymization,
        Tokenization $tokenization,
    ): Response {
        $config = config('academic-data-protection');
        $headers = ['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer'];

        if (! app()->environment('local', 'testing') || $config['enabled'] !== true
            || ! in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)) {
            return response('Not found.', 404, $headers);
        }

        $user = $request->user();
        if ($user === null) {
            return redirect()->guest(route('login'))->withHeaders($headers);
        }

        $privileged = $user->is_lab_instructor === true;

        $token = $request->query('resolve');
        if ($token !== null && ! $privileged) {
            return response('Token resolution requires the instructor role.', 403, $headers);
        }
        if ($token !== null && (! is_string($token) || ! preg_match('/^[a-f0-9]{64}$/D', $token))) {
            return response('Invalid lab token.', 400, $headers);
        }

        if (! is_file($dataset->path())) {
            return response('Initialize the synthetic dataset before opening the lab.', 503, $headers);
        }

        $db = $dataset->open();
        $db->exec('PRAGMA query_only = ON');

        $transactionsQuery = $db->query('SELECT reference, token, amount_cents, currency, occurred_on, status FROM transactions ORDER BY reference');
        if ($transactionsQuery === false) {
            throw new \RuntimeException('Unable to read lab transactions.');
        }
        $transactions = $transactionsQuery->fetchAll(\PDO::FETCH_ASSOC);

        $customersQuery = $db->query('SELECT full_name, email, phone, account FROM customers ORDER BY id');
        if ($customersQuery === false) {
            throw new \RuntimeException('Unable to read lab customers.');
        }
        $customers = $customersQuery->fetchAll(\PDO::FETCH_ASSOC);
        $mode = $request->query('technique', 'masking');
        $modes = ['masking', 'obfuscation', 'anonymization', 'tokenization'];
        if (! in_array($mode, $modes, true)) {
            return response('Unknown technique.', 400, $headers);
        }

        $fields = ['account' => 'Account ID', 'email' => 'Email address', 'phone' => 'Phone number', 'full_name' => 'Customer name'];
        $field = $request->query('field', 'account');
        $record = $request->query('record', '1');
        $recordNumber = is_string($record) ? filter_var($record, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => count($customers)]]) : false;
        if ($mode === 'masking' && (! is_string($field) || ! isset($fields[$field]) || $recordNumber === false)) {
            return response('Unknown masking field or customer.', 400, $headers);
        }

        $maskingPreview = null;
        if ($mode === 'masking') {
            $value = $customers[$recordNumber - 1][$field];
            $maskingPreview = [
                'field' => $field,
                'record' => $recordNumber,
                'fields' => $fields,
                'full' => $masking->preview($field, $value, false),
                'partial' => $masking->preview($field, $value, true),
                'original' => $privileged ? $value : null,
            ];
        }

        $anonymizationPreview = null;
        if ($mode === 'anonymization') {
            $minimum = $request->query('minimum', '5');
            $band = $request->query('band', '100');
            $minimumOptions = ['1', '5', '15', '20'];
            $bandOptions = ['10', '50', '100', '200'];
            if (! in_array($minimum, $minimumOptions, true) || ! in_array($band, $bandOptions, true)) {
                return response('Unknown anonymization settings.', 400, $headers);
            }

            $groups = $anonymization->aggregate($transactions, (int) $minimum, (int) $band);
            $anonymizationPreview = [
                'minimum' => $minimum,
                'band' => $band,
                'minimumOptions' => $minimumOptions,
                'bandOptions' => $bandOptions,
                'groups' => $groups,
                'published' => array_sum(array_column($groups, 'count')),
                'example' => $anonymization->generalize($transactions[0], (int) $band),
                'source' => $privileged ? [
                    'Reference' => $transactions[0]['reference'],
                    'Date' => $transactions[0]['occurred_on'],
                    'Amount' => number_format($transactions[0]['amount_cents'] / 100, 2).' '.$transactions[0]['currency'],
                ] : null,
            ];
        }

        $comparison = match ($mode) {
            'masking', 'anonymization', 'tokenization' => [],
            'obfuscation' => ['Input (fictional name)' => $customers[0]['full_name'], 'ROT13 output' => $obfuscation->apply($customers[0]['full_name'])],
        };
        foreach ($customers as &$customer) {
            foreach (array_keys($fields) as $column) {
                $customer[$column] = $masking->preview($column, $customer[$column], $mode === 'masking' || $privileged);
            }
        }
        unset($customer);

        $resolved = $token === null ? null : ($tokenization->resolve($db, $token) ?? 'Unknown lab token.');
        $tokenizationPreview = null;
        if ($mode === 'tokenization') {
            $byToken = collect($transactions)->groupBy('token');
            $selected = $token ?? $request->query('token', $transactions[0]['token']);
            if (! is_string($selected) || ! preg_match('/^[a-f0-9]{64}$/D', $selected)) {
                return response('Invalid lab token.', 400, $headers);
            }
            if ($token === null && ! $byToken->has($selected)) {
                return response('Unknown lab token.', 404, $headers);
            }

            $tokenizationPreview = [
                'selected' => $selected,
                'linked' => $byToken->get($selected, collect()),
                'resolved' => $resolved,
            ];
        }

        $response = Inertia::render('Academic/DataProtection', [
            'mode' => $mode,
            'modes' => $modes,
            'comparison' => $comparison,
            'maskingPreview' => $maskingPreview,
            'customers' => $mode === 'masking' ? $customers : [],
            'transactions' => $mode === 'tokenization' ? $transactions : [],
            'anonymizationPreview' => $anonymizationPreview,
            'privileged' => $privileged,
            'tokenizationPreview' => $tokenizationPreview,
            'customerCount' => count($customers),
            'transactionCount' => count($transactions),
        ])->toResponse($request);
        $response->headers->add($headers);

        return $response;
    }
}
