<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Protection Lab | Cyberspace</title>
    <style>
        :root { color-scheme: dark; font: 16px/1.55 system-ui, sans-serif; background: #111827; color: #f3f4f6; }
        body { max-width: 70rem; margin: 0 auto; padding: 2rem 1.25rem; }
        h1 { font-size: clamp(2rem, 5vw, 3.5rem); margin: 0; line-height: 1.1; }
        a { color: #bfdbfe; }
        nav { display: flex; flex-wrap: wrap; gap: .65rem; margin: 2rem 0 1rem; }
        nav a, button { border: 1px solid #64748b; border-radius: .45rem; padding: .5rem .75rem; }
        nav a[aria-current] { background: #bfdbfe; color: #172554; }
        section, details { border: 1px solid #475569; padding: 1.25rem; border-radius: .65rem; margin-bottom: 1rem; background: #1e293b; }
        h2 { margin-top: 0; }
        dt { font-weight: 650; }
        dd { margin: 0 0 .75rem; overflow-wrap: anywhere; font-family: ui-monospace, monospace; }
        .table { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .55rem; border-bottom: 1px solid #475569; }
        summary { cursor: pointer; font-weight: 650; }
        input { max-width: 100%; box-sizing: border-box; padding: .5rem; }
        body.masking-page { max-width: 75rem; }
        .masking-page header { margin-top: 1rem; }
        .masking-page nav a { text-decoration: none; }
        .masking-page nav a[aria-current] { background: #99f6e4; border-color: #99f6e4; color: #102622; }
        .masking-workbench { background: linear-gradient(145deg, #172741, #101a2c 70%); border-color: #415573; padding: clamp(1rem, 3vw, 2rem); }
        .masking-workbench h2 { font-size: clamp(1.65rem, 4vw, 2.5rem); margin-bottom: .25rem; letter-spacing: -.04em; }
        .masking-workbench p { color: #b8c6dc; }
        .masking-controls, .masking-results { display: grid; gap: 1rem; }
        .masking-controls { grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr)); align-items: end; margin: 1.5rem 0; }
        .masking-controls label { display: grid; gap: .4rem; font-weight: 650; }
        .masking-controls select, .masking-controls button { width: 100%; min-height: 2.75rem; border-radius: .5rem; font: inherit; }
        .masking-controls select { border: 1px solid #536784; background: #101a2c; color: #f3f4f6; padding: .5rem .7rem; }
        .masking-controls button { background: #99f6e4; color: #102622; border-color: #99f6e4; font-weight: 750; cursor: pointer; }
        .masking-results { grid-template-columns: repeat(auto-fit, minmax(min(100%, 14rem), 1fr)); }
        .masking-result { border: 1px solid #415573; border-radius: .65rem; padding: 1rem; background: #111c30; }
        .masking-result dd { margin: .8rem 0 0; color: #99f6e4; font-size: 1.12rem; }
        .masking-result dd:last-child { font-size: .88rem; color: #b8c6dc; font-family: inherit; }
        .masking-note { margin-bottom: 0; font-size: .92rem; }
        .obfuscation-input { display: grid; gap: .4rem; font-weight: 650; }
        .obfuscation-input textarea { box-sizing: border-box; width: 100%; min-height: 4.5rem; resize: vertical; background: #101a2c; border: 1px solid #536784; border-radius: .5rem; color: #f3f4f6; padding: .7rem; font: inherit; }
        .obfuscation-actions { display: flex; gap: .65rem; flex-wrap: wrap; margin-top: 1rem; }
        .obfuscation-actions button { background: #172741; color: #f3f4f6; cursor: pointer; font: inherit; }
        .obfuscation-actions button[data-restore] { background: #99f6e4; color: #102622; border-color: #99f6e4; font-weight: 750; }
        :focus-visible { outline: 2px solid #fde68a; outline-offset: 3px; }
    </style>
</head>
<body @class(['masking-page' => $mode === 'masking'])>
    <header>
        <p>Cyberspace · Academic demonstration</p>
        <h1>Data Protection Lab</h1>
        <p>{{ count($customers) }} fictional customers · {{ count($transactions) }} simulated transfers · {{ $privileged ? 'Instructor' : 'Viewer' }} access</p>
    </header>
    <nav aria-label="Protection techniques">
        @foreach ($modes as $option)
            <a href="?technique={{ $option }}" @if ($mode === $option) aria-current="page" @endif>{{ ucfirst($option) }}</a>
        @endforeach
    </nav>
    @if ($mode === 'masking')
    <section class="masking-workbench" aria-labelledby="masking-title">
        <h2 id="masking-title">Masking workbench</h2>
        <p>Pick a fictional customer and compare what each role can see.</p>
        <form method="get" class="masking-controls">
            <input type="hidden" name="technique" value="masking">
            <label>Sample customer
                <select name="record">
                    @foreach ($customers as $customer)
                        <option value="{{ $loop->iteration }}" @selected($maskingPreview['record'] === $loop->iteration)>Customer {{ $loop->iteration }}</option>
                    @endforeach
                </select>
            </label>
            <label>Field
                <select name="field">
                    @foreach ($maskingPreview['fields'] as $name => $label)
                        <option value="{{ $name }}" @selected($maskingPreview['field'] === $name)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit">Compare masks</button>
        </form>
        <dl class="masking-results">
            @if ($privileged)
                <div class="masking-result">
                    <dt>Original</dt><dd>{{ $maskingPreview['original'] }}</dd><dd>Synthetic source value for the demonstration.</dd>
                </div>
            @endif
            <div class="masking-result">
                <dt>Full mask · Viewer</dt><dd>{{ $maskingPreview['full'] }}</dd><dd>Hides every character while preserving length.</dd>
            </div>
            @if ($privileged)
                <div class="masking-result">
                    <dt>Partial mask · Instructor</dt>
                    <dd>{{ $maskingPreview['partial'] }}</dd>
                    <dd>{{ match ($maskingPreview['field']) {
                        'email' => 'Keeps the first character and email domain.',
                        'phone' => 'Keeps formatting and the last four digits.',
                        'full_name' => 'Keeps the initials and synthetic record number.',
                        default => 'Keeps the last four characters for account confirmation.',
                    } }}</dd>
                </div>
            @endif
        </dl>
        <p class="masking-note">The server masks values before sending the page. The original remains in the lab database.</p>
    </section>
    @elseif ($mode === 'obfuscation')
        @include('academic.obfuscation-workbench')
    @elseif ($mode === 'anonymization')
        @include('academic.anonymization-workbench', ['preview' => $anonymizationPreview])
    @elseif ($mode === 'tokenization')
        @include('academic.tokenization-workbench', ['preview' => $tokenizationPreview])
    @endif
    <details>
        <summary>How to use</summary>
        <ol>
            @switch($mode)
                @case('masking')
                    <li>Choose a sample customer and a field, then select <strong>Compare masks</strong>.</li>
                    <li>{{ $privileged ? 'Compare the original, full mask, and partial mask. Point out which characters the partial mask preserves.' : 'Check the full mask and see how it conceals the value while keeping its length.' }}</li>
                    <li>Open <strong>Masked customer records</strong> to see the rules applied across the customer list.</li>
                    @break
                @case('obfuscation')
                    <li>Pick a fictional example or enter your own demo text.</li>
                    <li>Switch between ROT13, Base64 encoding, and character reversal to compare the outputs.</li>
                    <li>Select <strong>Restore original</strong> and check for an exact match.</li>
                    @break
                @case('anonymization')
                    <li>Inspect the generalized transfer. Its date is reduced to the month, and its exact amount becomes a range.</li>
                    <li>Choose narrower amount bands and a higher minimum group size, then select <strong>Apply settings</strong>.</li>
                    <li>Compare the published and suppressed counts. Try widening the amount bands to see whether more transfers can be included.</li>
                    @break
                @case('tokenization')
                    <li>Open <strong>Simulated transfers</strong> and select a token from the ledger.</li>
                    <li>Compare the references, dates, and amounts associated with the selected token.</li>
                    @if ($privileged)
                        <li>Select <strong>Resolve token</strong> to retrieve the fictional account ID from the token vault.</li>
                    @else
                        <li>Token resolution requires instructor access.</li>
                    @endif
                    @break
            @endswitch
        </ol>
    </details>
    @if ($mode === 'masking')
        <details>
            <summary>Masked customer records</summary>
            <div class="table">
                <table>
                    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Masked account</th></tr></thead>
                    <tbody>
                    @foreach ($customers as $customer)
                        <tr><td>{{ $customer['full_name'] }}</td><td>{{ $customer['email'] }}</td><td>{{ $customer['phone'] }}</td><td>{{ $customer['account'] }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
    @if ($mode === 'tokenization')
        <details>
            <summary>Simulated transfers</summary>
            <div class="table">
                <table>
                    <thead><tr><th>Reference</th><th>Account token</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($transactions as $transaction)
                        <tr><td>{{ $transaction['reference'] }}</td><td><a href="?technique=tokenization&amp;token={{ $transaction['token'] }}">{{ $transaction['token'] }}</a></td><td>{{ number_format($transaction['amount_cents'] / 100, 2) }} {{ $transaction['currency'] }}</td><td>{{ $transaction['occurred_on'] }}</td><td>{{ $transaction['status'] }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
</body>
</html>
