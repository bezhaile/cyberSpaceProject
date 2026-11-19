<section class="masking-workbench" aria-labelledby="anonymization-title">
    <h2 id="anonymization-title">Anonymization workbench</h2>
    <p>Build a monthly transfer report from synthetic data. Adjust how much detail the report publishes.</p>
    <form method="get" class="masking-controls">
        <input type="hidden" name="technique" value="anonymization">
        <label>Amount band width
            <select name="band">
                @foreach ($preview['bandOptions'] as $width)
                    <option value="{{ $width }}" @selected($width === $preview['band'])>{{ $width }} currency units</option>
                @endforeach
            </select>
        </label>
        <label>Minimum transfers per group
            <select name="minimum">
                @foreach ($preview['minimumOptions'] as $minimum)
                    <option value="{{ $minimum }}" @selected($minimum === $preview['minimum'])>{{ $minimum }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Apply settings</button>
    </form>
    <div class="masking-results">
        @if ($preview['source'] !== null)
            <dl class="masking-result">
                <dt>Synthetic source example</dt>
                @foreach ($preview['source'] as $label => $value)
                    <dd>{{ $label }} · {{ $value }}</dd>
                @endforeach
            </dl>
        @endif
        <dl class="masking-result">
            <dt>Generalized example</dt>
            <dd>{{ $preview['example']['month'] }} · {{ $preview['example']['currency'] }}</dd>
            <dd>Amount band {{ $preview['example']['amount_band'] }}</dd>
        </dl>
        <dl class="masking-result">
            <dt>Report coverage</dt>
            <dd>{{ $preview['published'] }} of {{ count($transactions) }} transfers published</dd>
            <dd>{{ count($transactions) - $preview['published'] }} suppressed · {{ count($preview['groups']) }} groups displayed</dd>
        </dl>
    </div>
    <div class="table">
        <table>
            <caption>Published transfer counts by month, currency, and amount band</caption>
            <thead><tr><th>Month</th><th>Currency</th><th>Amount band</th><th>Transfers</th></tr></thead>
            <tbody>
            @forelse ($preview['groups'] as $group)
                <tr><td>{{ $group['month'] }}</td><td>{{ $group['currency'] }}</td><td>{{ $group['amount_band'] }}</td><td>{{ $group['count'] }}</td></tr>
            @empty
                <tr><td colspan="4">No groups meet the selected minimum.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="masking-note">The report omits transfer references and account tokens. Small-group suppression reduces detail. Counts measure transfers, and repeat transfers can belong to the same person. These settings do not guarantee anonymity.</p>
</section>
