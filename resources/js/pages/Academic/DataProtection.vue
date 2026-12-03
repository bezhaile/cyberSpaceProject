<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ChartColumnBig,
    Check,
    EyeOff,
    KeyRound,
    RefreshCw,
    ShieldCheck,
    Shuffle,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import type { Component } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dataProtection } from '@/routes/academic';

type Transaction = {
    reference: string;
    token: string;
    amount_cents: number;
    currency: string;
    occurred_on: string;
    status: string;
};

type MaskingPreview = {
    field: string;
    record: number;
    fields: Record<string, string>;
    full: string;
    partial: string | null;
    original: string | null;
};

type AnonymizationGroup = {
    month: string;
    currency: string;
    amount_band: string;
    count: number;
};

type AnonymizationPreview = {
    minimum: string;
    band: string;
    minimumOptions: string[];
    bandOptions: string[];
    groups: AnonymizationGroup[];
    published: number;
    example: {
        month: string;
        currency: string;
        amount_band: string;
    };
    source: Record<string, string> | null;
};

type TokenizationPreview = {
    selected: string;
    linked: Transaction[];
    resolved: string | null;
};

const props = defineProps<{
    mode: string;
    modes: string[];
    comparison: Record<string, string>;
    maskingPreview: MaskingPreview | null;
    customers: Record<string, string>[];
    transactions: Transaction[];
    anonymizationPreview: AnonymizationPreview | null;
    tokenizationPreview: TokenizationPreview | null;
    privileged: boolean;
    customerCount: number;
    transactionCount: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Data Protection Lab',
                href: dataProtection(),
            },
        ],
    },
});

const modeIcons: Record<string, Component> = {
    masking: EyeOff,
    obfuscation: Shuffle,
    anonymization: ChartColumnBig,
    tokenization: KeyRound,
};

const capitalize = (value: string): string =>
    value.charAt(0).toUpperCase() + value.slice(1);

const tabClass = (option: string): string =>
    option === props.mode
        ? 'bg-primary text-primary-foreground'
        : 'border bg-background text-muted-foreground hover:bg-accent hover:text-accent-foreground';

const maskingRecord = ref(String(props.maskingPreview?.record ?? 1));
const maskingField = ref(props.maskingPreview?.field ?? 'account');
const anonymizationBand = ref(props.anonymizationPreview?.band ?? '100');
const anonymizationMinimum = ref(props.anonymizationPreview?.minimum ?? '5');
const selectedToken = ref(
    props.tokenizationPreview?.selected ?? props.transactions[0]?.token ?? '',
);

const maskingFields = computed(() => props.maskingPreview?.fields ?? {});
const maskingFull = computed(() => props.maskingPreview?.full ?? '');
const maskingPartial = computed(() => props.maskingPreview?.partial ?? null);
const maskingOriginal = computed(() => props.maskingPreview?.original ?? null);

const maskingNote = computed(() => {
    switch (props.maskingPreview?.field) {
        case 'email':
            return 'Keeps the first character and email domain.';
        case 'phone':
            return 'Keeps formatting and the last four digits.';
        case 'full_name':
            return 'Keeps the first letter of each name word and masks the remaining letters.';
        default:
            return 'Keeps the last four characters for account confirmation.';
    }
});

const anonymizationGroups = computed(
    () => props.anonymizationPreview?.groups ?? [],
);
const anonymizationExample = computed(
    () => props.anonymizationPreview?.example ?? null,
);
const anonymizationSource = computed(
    () => props.anonymizationPreview?.source ?? null,
);
const anonymizationPublished = computed(
    () => props.anonymizationPreview?.published ?? 0,
);
const anonymizationBandOptions = computed(
    () => props.anonymizationPreview?.bandOptions ?? [],
);
const anonymizationMinimumOptions = computed(
    () => props.anonymizationPreview?.minimumOptions ?? [],
);
const suppressedTransfers = computed(
    () => props.transactionCount - anonymizationPublished.value,
);

const tokenizationSelected = computed(
    () => props.tokenizationPreview?.selected ?? '',
);
const tokenizationLinked = computed(
    () => props.tokenizationPreview?.linked ?? [],
);
const tokenizationResolved = computed(
    () => props.tokenizationPreview?.resolved ?? null,
);
const tokenOptions = computed(() => {
    const seen = new Set<string>();

    return props.transactions.filter((transaction) => {
        if (seen.has(transaction.token)) {
            return false;
        }

        seen.add(transaction.token);

        return true;
    });
});

const obfuscationInput = ref(
    props.comparison['Input (fictional name)'] ?? 'Demo Customer 1',
);
const obfuscationMethod = ref<'rot13' | 'base64' | 'reverse'>('rot13');
const obfuscationRestored = ref<string | null>(null);

const rot13 = (text: string): string =>
    text.replace(/[A-Za-z]/g, (letter) => {
        const base = letter >= 'a' ? 97 : 65;

        return String.fromCharCode(
            base + ((letter.charCodeAt(0) - base + 13) % 26),
        );
    });

const reverse = (text: string): string => Array.from(text).reverse().join('');

const base64Encode = (text: string): string =>
    btoa(String.fromCharCode(...new TextEncoder().encode(text)));

const base64Decode = (text: string): string =>
    new TextDecoder('utf-8', { ignoreBOM: true }).decode(
        Uint8Array.from(atob(text), (byte) => byte.charCodeAt(0)),
    );

const obfuscation = computed(() => {
    switch (obfuscationMethod.value) {
        case 'base64':
            return {
                encode: base64Encode,
                decode: base64Decode,
                description:
                    'Represents UTF-8 bytes as printable text. A standard decoder recovers the bytes.',
            };
        case 'reverse':
            return {
                encode: reverse,
                decode: reverse,
                description:
                    'Reverses the character order. Applying the same operation restores it.',
            };
        default:
            return {
                encode: rot13,
                decode: rot13,
                description:
                    'Shifts English letters by 13 positions. Digits and punctuation stay visible.',
            };
    }
});

const obfuscationOutput = computed(() =>
    obfuscationInput.value
        ? obfuscation.value.encode(obfuscationInput.value)
        : '',
);

const obfuscationVerification = computed(() => {
    if (obfuscationRestored.value === null) {
        return 'See how much effort it takes to recover the input.';
    }

    return obfuscationRestored.value === obfuscationInput.value
        ? 'Exact match with the original.'
        : 'The restored value differs from the original.';
});

const instructions = computed(() => {
    switch (props.mode) {
        case 'obfuscation':
            return [
                'Pick a fictional example or enter your own demo text.',
                'Switch between ROT13, Base64 encoding, and character reversal to compare the outputs.',
                'Select Restore original and check for an exact match.',
            ];
        case 'anonymization':
            return [
                'Inspect the generalized transfer. Its date is reduced to the month, and its exact amount becomes a range.',
                'Choose narrower amount bands and a higher minimum group size, then select Apply settings.',
                'Compare the published and suppressed counts. Try widening the amount bands to see whether more transfers can be included.',
            ];
        case 'tokenization':
            return [
                'Select a token to see its linked transfers.',
                'Compare the references, dates, and amounts associated with the selected token.',
                props.privileged
                    ? 'Select Resolve token to retrieve the fictional account ID from the vault.'
                    : 'Token resolution requires instructor access.',
            ];
        default:
            return [
                'Choose a sample customer and a field, then select Compare masks.',
                props.privileged
                    ? 'Compare the original, full mask, and partial mask. Point out which characters the partial mask preserves.'
                    : 'Compare the attribute-based mask with the full mask and see which characters each rule preserves.',
                'Open Masked customer records to see the rules applied across the customer list.',
            ];
    }
});

const applyMasking = (): void => {
    router.get(
        dataProtection.url(),
        {
            technique: 'masking',
            record: maskingRecord.value,
            field: maskingField.value,
        },
        { preserveState: true, preserveScroll: true },
    );
};

const applyAnonymization = (): void => {
    router.get(
        dataProtection.url(),
        {
            technique: 'anonymization',
            band: anonymizationBand.value,
            minimum: anonymizationMinimum.value,
        },
        { preserveState: true, preserveScroll: true },
    );
};

const applyToken = (): void => {
    router.get(
        dataProtection.url(),
        {
            technique: 'tokenization',
            token: selectedToken.value,
        },
        { preserveState: true, preserveScroll: true },
    );
};

const selectToken = (token: string): void => {
    selectedToken.value = token;
    applyToken();
};

const resolveToken = (): void => {
    router.get(
        dataProtection.url(),
        {
            technique: 'tokenization',
            resolve: selectedToken.value,
        },
        { preserveState: true, preserveScroll: true },
    );
};

const restoreObfuscation = (): void => {
    obfuscationRestored.value = obfuscation.value.decode(
        obfuscationOutput.value,
    );
};

const setObfuscationSample = (value: string): void => {
    obfuscationInput.value = value;
    obfuscationRestored.value = null;
};

watch(
    () => props.maskingPreview,
    (preview) => {
        if (preview) {
            maskingRecord.value = String(preview.record);
            maskingField.value = preview.field;
        }
    },
);

watch(
    () => props.anonymizationPreview,
    (preview) => {
        if (preview) {
            anonymizationBand.value = preview.band;
            anonymizationMinimum.value = preview.minimum;
        }
    },
);

watch(
    () => props.tokenizationPreview,
    (preview) => {
        if (preview) {
            selectedToken.value = preview.selected;
        }
    },
);

watch([obfuscationInput, obfuscationMethod], () => {
    obfuscationRestored.value = null;
});
</script>

<template>
    <Head title="Data Protection Lab" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <header class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <Badge variant="secondary">Academic demonstration</Badge>
                <Badge :variant="privileged ? 'default' : 'outline'">
                    {{ privileged ? 'Instructor' : 'Viewer' }} access
                </Badge>
            </div>

            <div class="flex flex-col gap-2">
                <h1 class="text-2xl font-semibold tracking-tight md:text-3xl">
                    Data Protection Lab
                </h1>
                <p class="max-w-3xl text-sm leading-6 text-muted-foreground">
                    Compare masking, obfuscation, anonymization, and
                    tokenization on the same fictional financial dataset. The
                    lab applies protection at the display boundary and keeps the
                    stored source available for instructor comparison.
                </p>
            </div>

            <div
                class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-muted-foreground"
            >
                <span class="inline-flex items-center gap-1.5">
                    <ShieldCheck class="size-4" />
                    {{ customerCount }} fictional customers
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <KeyRound class="size-4" />
                    {{ transactionCount }} simulated transfers
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <EyeOff class="size-4" />
                    {{ modes.length }} protection techniques
                </span>
            </div>
        </header>

        <nav class="flex flex-wrap gap-2" aria-label="Protection techniques">
            <Link
                v-for="option in modes"
                :key="option"
                :href="dataProtection({ query: { technique: option } })"
                preserve-scroll
                :class="[
                    'inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition',
                    tabClass(option),
                ]"
            >
                <component :is="modeIcons[option]" class="size-4" />
                {{ capitalize(option) }}
            </Link>
        </nav>

        <Card v-if="mode === 'masking' && maskingPreview">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <EyeOff class="size-5 text-teal-600 dark:text-teal-300" />
                    Masking workbench
                </CardTitle>
                <CardDescription>
                    Pick a fictional customer and compare what each role can
                    see.
                </CardDescription>
            </CardHeader>
            <CardContent class="space-y-6">
                <form
                    class="grid gap-4 sm:grid-cols-[1fr_1fr_auto]"
                    @submit.prevent="applyMasking"
                >
                    <label class="grid gap-2 text-sm font-medium">
                        Sample customer
                        <select
                            v-model="maskingRecord"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="(customer, index) in customers"
                                :key="index"
                                :value="String(index + 1)"
                            >
                                Customer {{ index + 1 }}
                            </option>
                        </select>
                    </label>

                    <label class="grid gap-2 text-sm font-medium">
                        Field
                        <select
                            v-model="maskingField"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="(label, key) in maskingFields"
                                :key="key"
                                :value="key"
                            >
                                {{ label }}
                            </option>
                        </select>
                    </label>

                    <Button type="submit" class="self-end">
                        Compare masks
                    </Button>
                </form>

                <div class="grid gap-4 md:grid-cols-3">
                    <div
                        v-if="privileged && maskingOriginal"
                        class="rounded-lg border bg-muted/40 p-4"
                    >
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Original
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ maskingOriginal }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            Synthetic source value for the demonstration.
                        </p>
                    </div>

                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Full mask
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ maskingFull }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            Hides every character while preserving length.
                        </p>
                    </div>

                    <div
                        v-if="maskingPartial"
                        class="rounded-lg border bg-muted/40 p-4"
                    >
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Attribute-based mask
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ maskingPartial }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            {{ maskingNote }}
                        </p>
                    </div>
                </div>

                <p class="text-xs text-muted-foreground">
                    The server masks values before sending the page. The
                    original remains in the lab database.
                </p>

                <details class="rounded-lg border">
                    <summary
                        class="cursor-pointer px-4 py-3 text-sm font-medium"
                    >
                        Masked customer records
                    </summary>
                    <div class="overflow-x-auto border-t">
                        <table class="w-full text-sm">
                            <thead
                                class="bg-muted/50 text-left text-xs tracking-wide text-muted-foreground uppercase"
                            >
                                <tr>
                                    <th class="px-4 py-2">Name</th>
                                    <th class="px-4 py-2">Email</th>
                                    <th class="px-4 py-2">Phone</th>
                                    <th class="px-4 py-2">Masked account</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(customer, index) in customers"
                                    :key="index"
                                    class="border-t"
                                >
                                    <td class="px-4 py-2">
                                        {{ customer.full_name }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ customer.email }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ customer.phone }}
                                    </td>
                                    <td class="px-4 py-2 font-mono">
                                        {{ customer.account }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </details>
            </CardContent>
        </Card>

        <Card v-else-if="mode === 'obfuscation'">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <Shuffle
                        class="size-5 text-amber-600 dark:text-amber-300"
                    />
                    Obfuscation workbench
                </CardTitle>
                <CardDescription>
                    Transform a fictional value, then recover it without a
                    password or key.
                </CardDescription>
            </CardHeader>
            <CardContent class="space-y-5">
                <label class="grid gap-2 text-sm font-medium">
                    Demo text
                    <textarea
                        v-model="obfuscationInput"
                        maxlength="160"
                        class="min-h-24 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                    />
                </label>

                <div class="flex flex-wrap gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="setObfuscationSample('Demo Customer 1')"
                    >
                        Customer name
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="setObfuscationSample('LAB-TRANSFER-1042')"
                    >
                        Transfer reference
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="
                            setObfuscationSample('Demo transfer to Montréal')
                        "
                    >
                        Payment memo
                    </Button>
                </div>

                <div class="grid gap-4 sm:grid-cols-[1fr_auto]">
                    <label class="grid gap-2 text-sm font-medium">
                        Transformation
                        <select
                            v-model="obfuscationMethod"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option value="rot13">ROT13</option>
                            <option value="base64">Base64 encoding</option>
                            <option value="reverse">Character reversal</option>
                        </select>
                    </label>

                    <Button
                        type="button"
                        class="self-end"
                        :disabled="!obfuscationInput"
                        @click="restoreObfuscation"
                    >
                        <RefreshCw class="size-4" />
                        Restore original
                    </Button>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Original
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ obfuscationInput || 'Enter demo text' }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            Text before transformation.
                        </p>
                    </div>

                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Transformed
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ obfuscationOutput || 'Waiting for input' }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            {{ obfuscation.description }}
                        </p>
                    </div>

                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Restored
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{
                                obfuscationRestored ?? 'Select Restore original'
                            }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            {{ obfuscationVerification }}
                        </p>
                    </div>
                </div>

                <p class="text-xs text-muted-foreground">
                    Each method changes the representation of the data. Anyone
                    who knows the method can reverse it. These transformations
                    provide no confidentiality. Text edits stay in the browser.
                </p>
            </CardContent>
        </Card>

        <Card v-else-if="mode === 'anonymization' && anonymizationPreview">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <ChartColumnBig
                        class="size-5 text-blue-600 dark:text-blue-300"
                    />
                    Anonymization workbench
                </CardTitle>
                <CardDescription>
                    Build a monthly transfer report from synthetic data. Adjust
                    how much detail the report publishes.
                </CardDescription>
            </CardHeader>
            <CardContent class="space-y-6">
                <form
                    class="grid gap-4 sm:grid-cols-[1fr_1fr_auto]"
                    @submit.prevent="applyAnonymization"
                >
                    <label class="grid gap-2 text-sm font-medium">
                        Amount band width
                        <select
                            v-model="anonymizationBand"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="width in anonymizationBandOptions"
                                :key="width"
                                :value="width"
                            >
                                {{ width }} currency units
                            </option>
                        </select>
                    </label>

                    <label class="grid gap-2 text-sm font-medium">
                        Minimum transfers per group
                        <select
                            v-model="anonymizationMinimum"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="minimum in anonymizationMinimumOptions"
                                :key="minimum"
                                :value="minimum"
                            >
                                {{ minimum }}
                            </option>
                        </select>
                    </label>

                    <Button type="submit" class="self-end">
                        Apply settings
                    </Button>
                </form>

                <div class="grid gap-4 md:grid-cols-3">
                    <div
                        v-if="anonymizationSource"
                        class="rounded-lg border bg-muted/40 p-4"
                    >
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Synthetic source example
                        </p>
                        <p
                            v-for="(value, label) in anonymizationSource"
                            :key="label"
                            class="mt-2 font-mono text-sm break-all"
                        >
                            {{ label }} · {{ value }}
                        </p>
                    </div>

                    <div
                        v-if="anonymizationExample"
                        class="rounded-lg border bg-muted/40 p-4"
                    >
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Generalized example
                        </p>
                        <p class="mt-2 font-mono text-sm">
                            {{ anonymizationExample.month }} ·
                            {{ anonymizationExample.currency }}
                        </p>
                        <p class="mt-1 font-mono text-sm">
                            Amount band {{ anonymizationExample.amount_band }}
                        </p>
                    </div>

                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Report coverage
                        </p>
                        <p class="mt-2 text-sm font-medium">
                            {{ anonymizationPublished }} of
                            {{ transactionCount }} transfers published
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ suppressedTransfers }} suppressed ·
                            {{ anonymizationGroups.length }} groups displayed
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <caption
                            class="border-b bg-muted/50 px-4 py-3 text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            Published transfer counts by month, currency, and
                            amount band
                        </caption>
                        <thead
                            class="text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="px-4 py-2">Month</th>
                                <th class="px-4 py-2">Currency</th>
                                <th class="px-4 py-2">Amount band</th>
                                <th class="px-4 py-2">Transfers</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="group in anonymizationGroups"
                                :key="`${group.month}-${group.currency}-${group.amount_band}`"
                                class="border-t"
                            >
                                <td class="px-4 py-2">{{ group.month }}</td>
                                <td class="px-4 py-2">{{ group.currency }}</td>
                                <td class="px-4 py-2">
                                    {{ group.amount_band }}
                                </td>
                                <td class="px-4 py-2">{{ group.count }}</td>
                            </tr>
                            <tr
                                v-if="anonymizationGroups.length === 0"
                                class="border-t"
                            >
                                <td
                                    colspan="4"
                                    class="px-4 py-3 text-muted-foreground"
                                >
                                    No groups meet the selected minimum.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="text-xs text-muted-foreground">
                    The report omits transfer references and account tokens.
                    Small-group suppression reduces detail. Counts measure
                    transfers, and repeat transfers can belong to the same
                    person. These settings do not guarantee anonymity.
                </p>
            </CardContent>
        </Card>

        <Card v-else-if="mode === 'tokenization' && tokenizationPreview">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <KeyRound
                        class="size-5 text-emerald-600 dark:text-emerald-300"
                    />
                    Tokenization workbench
                </CardTitle>
                <CardDescription>
                    See how a bank can group transfers by account without
                    putting account IDs in the transfer ledger.
                </CardDescription>
            </CardHeader>
            <CardContent class="space-y-6">
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Selected token
                        </p>
                        <p class="mt-2 font-mono text-sm break-all">
                            {{ tokenizationSelected }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            {{ tokenizationLinked.length }} linked transfers
                        </p>
                    </div>

                    <div class="rounded-lg border bg-muted/40 p-4">
                        <p
                            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            Account ID in the token vault
                        </p>
                        <p
                            class="mt-2 flex items-center gap-2 font-mono text-sm break-all"
                        >
                            {{
                                tokenizationResolved ??
                                (privileged
                                    ? 'Ready to resolve'
                                    : 'Instructor access required')
                            }}
                            <Check
                                v-if="tokenizationResolved"
                                class="size-4 shrink-0 text-emerald-600 dark:text-emerald-300"
                            />
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            The vault stores the mapping between the token and
                            the fictional account ID.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-end gap-3">
                    <label
                        class="grid min-w-64 flex-1 gap-2 text-sm font-medium"
                    >
                        Select a token
                        <select
                            v-model="selectedToken"
                            class="h-9 rounded-md border border-input bg-background px-3 font-mono text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                        >
                            <option
                                v-for="transaction in tokenOptions"
                                :key="transaction.token"
                                :value="transaction.token"
                            >
                                {{ transaction.token }}
                            </option>
                        </select>
                    </label>

                    <Button type="button" variant="outline" @click="applyToken">
                        View linked transfers
                    </Button>

                    <Button
                        v-if="privileged && tokenizationLinked.length > 0"
                        type="button"
                        @click="resolveToken"
                    >
                        Resolve token
                    </Button>
                </div>

                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <caption
                            class="border-b bg-muted/50 px-4 py-3 text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            Transfers linked to this token
                        </caption>
                        <thead
                            class="text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="px-4 py-2">Reference</th>
                                <th class="px-4 py-2">Amount</th>
                                <th class="px-4 py-2">Date</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="transfer in tokenizationLinked"
                                :key="transfer.reference"
                                class="border-t"
                            >
                                <td class="px-4 py-2 font-mono">
                                    {{ transfer.reference }}
                                </td>
                                <td class="px-4 py-2">
                                    {{
                                        (transfer.amount_cents / 100).toFixed(2)
                                    }}
                                    {{ transfer.currency }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ transfer.occurred_on }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ transfer.status }}
                                </td>
                            </tr>
                            <tr
                                v-if="tokenizationLinked.length === 0"
                                class="border-t"
                            >
                                <td
                                    colspan="4"
                                    class="px-4 py-3 text-muted-foreground"
                                >
                                    No simulated transfers match this token.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <details class="rounded-lg border">
                    <summary
                        class="cursor-pointer px-4 py-3 text-sm font-medium"
                    >
                        Simulated transfers ({{ transactions.length }})
                    </summary>
                    <div class="overflow-x-auto border-t">
                        <table class="w-full text-sm">
                            <thead
                                class="bg-muted/50 text-left text-xs tracking-wide text-muted-foreground uppercase"
                            >
                                <tr>
                                    <th class="px-4 py-2">Reference</th>
                                    <th class="px-4 py-2">Account token</th>
                                    <th class="px-4 py-2">Amount</th>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="transfer in transactions"
                                    :key="transfer.reference"
                                    class="border-t"
                                >
                                    <td class="px-4 py-2 font-mono">
                                        {{ transfer.reference }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <button
                                            type="button"
                                            class="max-w-48 truncate text-left font-mono text-primary underline-offset-4 hover:underline"
                                            :title="transfer.token"
                                            @click="selectToken(transfer.token)"
                                        >
                                            {{ transfer.token }}
                                        </button>
                                    </td>
                                    <td class="px-4 py-2">
                                        {{
                                            (
                                                transfer.amount_cents / 100
                                            ).toFixed(2)
                                        }}
                                        {{ transfer.currency }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ transfer.occurred_on }}
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ transfer.status }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </details>

                <p class="text-xs text-muted-foreground">
                    A repeated token still links records. Anyone who gains
                    access to the vault mapping can recover the account ID.
                </p>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle>How to use this workbench</CardTitle>
            </CardHeader>
            <CardContent>
                <ol
                    class="list-decimal space-y-2 pl-5 text-sm leading-6 text-muted-foreground"
                >
                    <li v-for="instruction in instructions" :key="instruction">
                        {{ instruction }}
                    </li>
                </ol>
            </CardContent>
        </Card>

        <p class="text-xs leading-5 text-muted-foreground">
            Academic demonstration only. All records are fictional and the lab
            runs locally. These settings illustrate protection techniques; they
            do not prove that re-identification is impossible or satisfy a
            production compliance assessment.
        </p>
    </div>
</template>
