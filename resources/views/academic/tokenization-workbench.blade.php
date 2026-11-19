<section class="masking-workbench" aria-labelledby="tokenization-title">
    <h2 id="tokenization-title">Tokenization workbench</h2>
    <p>See how a bank can group transfers by account without putting account IDs in the transfer ledger.</p>
    <div class="masking-results">
        <dl class="masking-result">
            <dt>Selected token</dt>
            <dd>{{ $preview['selected'] }}</dd>
            <dd>{{ $preview['linked']->count() }} linked transfers</dd>
        </dl>
        <dl class="masking-result">
            <dt>Account ID in the token vault</dt>
            <dd>{{ $preview['resolved'] ?? ($privileged ? 'Ready to resolve' : 'Instructor access required') }}</dd>
            <dd>The vault stores the mapping between the token and the fictional account ID.</dd>
        </dl>
    </div>
    @if ($privileged && $preview['linked']->isNotEmpty())
        <form method="get" class="obfuscation-actions">
            <input type="hidden" name="technique" value="tokenization">
            <input type="hidden" name="resolve" value="{{ $preview['selected'] }}">
            <button type="submit" data-restore>Resolve token</button>
        </form>
    @endif
    <div class="table">
        <table>
            <caption>Transfers linked to this token</caption>
            <thead><tr><th>Reference</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($preview['linked'] as $transfer)
                <tr><td>{{ $transfer['reference'] }}</td><td>{{ number_format($transfer['amount_cents'] / 100, 2) }} {{ $transfer['currency'] }}</td><td>{{ $transfer['occurred_on'] }}</td><td>{{ $transfer['status'] }}</td></tr>
            @empty
                <tr><td colspan="4">No simulated transfers match this token.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="masking-note">A repeated token still links records. Anyone who gains access to the vault mapping can recover the account ID.</p>
</section>
