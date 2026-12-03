<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    ChartColumnBig,
    EyeOff,
    KeyRound,
    LockKeyhole,
    ShieldAlert,
    ShieldCheck,
    Shuffle,
} from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { buttonVariants } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard, home, login } from '@/routes';
import { dataProtection } from '@/routes/academic';

const labUrl = dataProtection().url;

const techniques = [
    {
        title: 'Masking',
        description:
            'Replace characters at display time while the stored value stays intact. Full masks hide everything; partial masks keep selected suffixes.',
        example: 'LAB-ACCOUNT-0001 → ************0001',
        note: 'The stored value does not change when the displayed value is masked.',
        icon: EyeOff,
        iconClass: 'text-teal-600 dark:text-teal-300',
    },
    {
        title: 'Obfuscation',
        description:
            'Change the representation of a value with ROT13, Base64, or character reversal. Each method is reversible with a standard operation.',
        example: 'Demo Customer 1 → Qrzb Phfgbzre 1',
        note: 'No secret is required to restore the input, so the transformation offers no confidentiality.',
        icon: Shuffle,
        iconClass: 'text-amber-600 dark:text-amber-300',
    },
    {
        title: 'Anonymization',
        description:
            'Group transfers by month, currency, and amount band. Publish group counts and suppress groups below the selected minimum.',
        example: '2026-01 · CAD · 200–299 → 17 transfers',
        note: 'The report omits references, exact dates, exact amounts, and account tokens.',
        icon: ChartColumnBig,
        iconClass: 'text-blue-600 dark:text-blue-300',
    },
    {
        title: 'Tokenization',
        description:
            'Replace each account ID with a stable 64-character token. Both transfers for an account keep the same token, so they remain linkable.',
        example: 'a3f1c8…9c2e → 2 linked transfers',
        note: 'The token does not encode the account ID; the mapping lives in the vault.',
        icon: KeyRound,
        iconClass: 'text-emerald-600 dark:text-emerald-300',
    },
];

const stats = [
    { value: '50', label: 'Fictional customers' },
    { value: '100', label: 'Linked transfers' },
    { value: '4', label: 'Protection techniques' },
    { value: '1', label: 'Local demonstration' },
];

const steps = [
    {
        title: 'Pick a workbench',
        description:
            'Choose masking, obfuscation, anonymization, or tokenization.',
    },
    {
        title: 'Compare the output',
        description:
            'See the protected value next to the original synthetic source.',
    },
    {
        title: 'Adjust the rules',
        description:
            'Change fields, transformations, amount bands, or group thresholds.',
    },
    {
        title: 'Review the trade-off',
        description:
            'Decide how much detail the output needs while reducing exposure.',
    },
];
</script>

<template>
    <Head title="Welcome">
        <meta
            name="description"
            content="A local, hands-on lab for masking, obfuscation, anonymization, and tokenization using 50 fictional customers and 100 linked transfers."
        />
    </Head>

    <div class="relative min-h-svh bg-background text-foreground">
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 overflow-hidden"
        >
            <div
                class="absolute -top-32 left-1/2 h-[28rem] w-[28rem] -translate-x-1/2 rounded-full bg-teal-500/10 blur-3xl"
            />
            <div
                class="absolute top-1/3 -right-32 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"
            />
        </div>

        <header
            class="sticky top-0 z-50 border-b border-border bg-background/80 backdrop-blur-xl"
        >
            <div
                class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-6 py-4 lg:px-8"
            >
                <Link
                    :href="home()"
                    class="group flex items-center gap-3"
                    aria-label="Cyberspace Data Protection Lab home"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl border border-teal-600/20 bg-teal-500/10 text-teal-600 transition group-hover:border-teal-600/40 dark:border-teal-300/20 dark:text-teal-300"
                    >
                        <ShieldCheck class="size-5" />
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-semibold tracking-wide">
                            Cyberspace
                        </span>
                        <span
                            class="block text-[10px] font-medium tracking-[0.2em] text-muted-foreground uppercase"
                        >
                            Data Protection Lab
                        </span>
                    </span>
                </Link>

                <nav
                    class="hidden items-center gap-6 text-sm text-muted-foreground lg:flex"
                    aria-label="Primary"
                >
                    <a
                        href="#workbenches"
                        class="transition-colors hover:text-foreground"
                        >Workbenches</a
                    >
                    <a
                        href="#how-it-works"
                        class="transition-colors hover:text-foreground"
                        >How it works</a
                    >
                </nav>

                <div class="flex items-center gap-2">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="dashboard()"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm text-muted-foreground transition hover:text-foreground"
                        >
                            Dashboard
                            <ArrowUpRight class="size-3.5" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-lg px-3 py-2 text-sm text-muted-foreground transition hover:text-foreground"
                        >
                            Log in
                        </Link>
                    </template>
                    <a :href="labUrl" :class="buttonVariants({ size: 'sm' })">
                        Open the lab
                        <ArrowRight class="size-4" />
                    </a>
                </div>
            </div>
        </header>

        <main class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
            <section
                class="grid items-center gap-12 pt-16 pb-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:pt-24 lg:pb-16"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <Badge variant="secondary">
                            Cybersecurity Group Project
                        </Badge>
                        <Badge variant="outline"
                            >George Brown Polytechnic</Badge
                        >
                    </div>

                    <h1
                        class="mt-6 max-w-3xl text-4xl font-semibold tracking-[-0.03em] sm:text-5xl lg:text-6xl"
                    >
                        Protecting sensitive financial data
                        <span
                            class="mt-2 block text-teal-600 dark:text-teal-300"
                        >
                            without giving up its usefulness.
                        </span>
                    </h1>

                    <p
                        class="mt-6 max-w-2xl text-base leading-7 text-muted-foreground sm:text-lg"
                    >
                        A local, hands-on lab for masking, obfuscation,
                        anonymization, and tokenization. Follow fictional
                        account
                        <span class="font-mono text-foreground"
                            >LAB-ACCOUNT-0001</span
                        >
                        through four workbenches and see how each technique
                        changes the data a reader can recover.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            :href="labUrl"
                            :class="buttonVariants({ size: 'lg' })"
                        >
                            Open the Data Protection Lab
                            <ArrowRight class="size-4" />
                        </a>
                        <a
                            href="#workbenches"
                            :class="
                                buttonVariants({
                                    variant: 'outline',
                                    size: 'lg',
                                })
                            "
                        >
                            Explore the workbenches
                        </a>
                    </div>

                    <p
                        class="mt-6 flex items-center gap-2 text-xs text-muted-foreground"
                    >
                        <LockKeyhole class="size-3.5" />
                        Runs locally · All records are fictional
                    </p>
                </div>

                <Card class="overflow-hidden">
                    <CardHeader class="border-b">
                        <div class="flex items-center justify-between gap-3">
                            <CardTitle
                                class="flex items-center gap-2 text-base"
                            >
                                <LockKeyhole
                                    class="size-4 text-teal-600 dark:text-teal-300"
                                />
                                Example output
                            </CardTitle>
                            <Badge variant="secondary">
                                Masking + tokenization
                            </Badge>
                        </div>
                        <CardDescription>
                            A sample record from the fictional dataset.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="rounded-lg border bg-muted/40 p-3">
                            <div
                                class="flex items-center justify-between text-xs text-muted-foreground"
                            >
                                <span>Account ID</span>
                                <span>Partial mask</span>
                            </div>
                            <div
                                class="mt-2 flex flex-wrap items-center gap-2 font-mono text-xs"
                            >
                                <code>LAB-ACCOUNT-0001</code>
                                <ArrowRight
                                    class="size-3 text-muted-foreground"
                                />
                                <code class="text-teal-600 dark:text-teal-300"
                                    >************0001</code
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-lg border bg-muted/40 p-3">
                                <div class="text-xs text-muted-foreground">
                                    Token
                                </div>
                                <div
                                    class="mt-1 font-mono text-xs break-all text-blue-600 dark:text-blue-300"
                                >
                                    a3f1c8…9c2e
                                </div>
                                <div class="mt-1 text-xs text-muted-foreground">
                                    64 hex characters
                                </div>
                            </div>
                            <div class="rounded-lg border bg-muted/40 p-3">
                                <div class="text-xs text-muted-foreground">
                                    Linked transfers
                                </div>
                                <div class="mt-1 text-lg font-semibold">2</div>
                                <div class="mt-1 text-xs text-muted-foreground">
                                    CAD and USD
                                </div>
                            </div>
                        </div>

                        <div class="rounded-lg border bg-muted/40 p-3">
                            <div class="text-xs text-muted-foreground">
                                Stored source
                            </div>
                            <div class="mt-1 text-sm">
                                Remains in the lab database.
                            </div>
                            <div class="mt-1 text-xs text-muted-foreground">
                                The page receives only the value it needs to
                                display.
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </section>

            <section
                aria-label="Lab dataset"
                class="grid grid-cols-2 gap-4 pb-16 lg:pb-20 xl:grid-cols-4"
            >
                <Card v-for="stat in stats" :key="stat.label">
                    <CardContent>
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            {{ stat.label }}
                        </p>
                        <p class="mt-1 text-2xl font-semibold">
                            {{ stat.value }}
                        </p>
                    </CardContent>
                </Card>
            </section>

            <section
                id="workbenches"
                class="scroll-mt-24 border-t py-16 lg:py-24"
            >
                <div class="max-w-2xl">
                    <p
                        class="text-xs font-semibold tracking-wide text-teal-600 uppercase dark:text-teal-300"
                    >
                        Four workbenches
                    </p>
                    <h2
                        class="mt-2 text-3xl font-semibold tracking-[-0.02em] sm:text-4xl"
                    >
                        Four ways to reduce exposure.
                    </h2>
                    <p class="mt-4 text-sm leading-6 text-muted-foreground">
                        Each technique changes what a reader can see, link, or
                        recover. The lab demonstrates all four on the same
                        fictional dataset.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <Card
                        v-for="(technique, index) in techniques"
                        :key="technique.title"
                    >
                        <CardHeader>
                            <div class="flex items-center justify-between">
                                <span
                                    :class="[
                                        'flex size-10 items-center justify-center rounded-lg border bg-muted/40',
                                        technique.iconClass,
                                    ]"
                                >
                                    <component
                                        :is="technique.icon"
                                        class="size-5"
                                    />
                                </span>
                                <span
                                    class="font-mono text-xs text-muted-foreground"
                                >
                                    0{{ index + 1 }}
                                </span>
                            </div>
                            <CardTitle class="text-base">
                                {{ technique.title }}
                            </CardTitle>
                            <CardDescription>
                                {{ technique.description }}
                            </CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div
                                class="rounded-md border bg-muted/50 px-3 py-2 font-mono text-xs break-words"
                            >
                                {{ technique.example }}
                            </div>
                            <p class="text-xs leading-5 text-muted-foreground">
                                {{ technique.note }}
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </section>

            <section
                id="how-it-works"
                class="scroll-mt-24 border-t py-16 lg:py-24"
            >
                <div class="max-w-2xl">
                    <p
                        class="text-xs font-semibold tracking-wide text-teal-600 uppercase dark:text-teal-300"
                    >
                        Guided demo
                    </p>
                    <h2
                        class="mt-2 text-3xl font-semibold tracking-[-0.02em] sm:text-4xl"
                    >
                        Follow one account through four workbenches.
                    </h2>
                    <p class="mt-4 text-sm leading-6 text-muted-foreground">
                        Start with
                        <span class="font-mono text-foreground"
                            >LAB-ACCOUNT-0001</span
                        >, then compare it with accounts 0002, 0007, and 0050.
                        The full dataset is used for anonymization because group
                        size depends on every transfer.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <Card v-for="(step, index) in steps" :key="step.title">
                        <CardContent>
                            <span
                                class="font-mono text-xs text-muted-foreground"
                            >
                                0{{ index + 1 }}
                            </span>
                            <h3 class="mt-2 text-sm font-semibold">
                                {{ step.title }}
                            </h3>
                            <p
                                class="mt-1 text-xs leading-5 text-muted-foreground"
                            >
                                {{ step.description }}
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </section>

            <section class="pb-16 lg:pb-24">
                <Card class="border-amber-500/30 bg-amber-500/5">
                    <CardContent
                        class="flex flex-col gap-3 sm:flex-row sm:items-start"
                    >
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-300"
                        >
                            <ShieldAlert class="size-5" />
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold">
                                Academic demonstration only
                            </h2>
                            <p
                                class="mt-1 text-sm leading-6 text-muted-foreground"
                            >
                                All records are fictional and the lab runs
                                locally. The results describe this
                                configuration; they are not a production
                                deployment, a legal compliance assessment, or
                                proof that re-identification is impossible.
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </section>
        </main>

        <footer class="border-t">
            <div
                class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-6 py-8 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between lg:px-8"
            >
                <p>
                    Cyberspace Data Protection Lab · Group Three · George Brown
                    Polytechnic · November 2026
                </p>
                <nav class="flex flex-wrap gap-4" aria-label="Footer">
                    <a :href="labUrl" class="transition hover:text-foreground">
                        Open the lab
                    </a>
                    <a
                        href="#how-it-works"
                        class="transition hover:text-foreground"
                    >
                        How it works
                    </a>
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="dashboard()"
                            class="transition hover:text-foreground"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="transition hover:text-foreground"
                        >
                            Log in
                        </Link>
                    </template>
                </nav>
            </div>
        </footer>
    </div>
</template>
