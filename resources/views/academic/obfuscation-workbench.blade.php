<section id="obfuscation-workbench" class="masking-workbench" aria-labelledby="obfuscation-title">
    <h2 id="obfuscation-title">Obfuscation workbench</h2>
    <p>Transform a fictional value, then recover it without a password or key.</p>
    <label class="obfuscation-input">Demo text
        <textarea maxlength="160" id="obfuscation-input">{{ $comparison['Input (fictional name)'] }}</textarea>
    </label>
    <div class="obfuscation-actions" aria-label="Synthetic examples">
        <button type="button" data-sample="{{ $comparison['Input (fictional name)'] }}">Customer name</button>
        <button type="button" data-sample="LAB-TRANSFER-1042">Transfer reference</button>
        <button type="button" data-sample="Demo transfer to Montréal">Payment memo</button>
    </div>
    <div class="masking-controls">
        <label>Transformation
            <select id="obfuscation-method">
                <option value="rot13">ROT13</option>
                <option value="base64">Base64 encoding</option>
                <option value="reverse">Character reversal</option>
            </select>
        </label>
        <button type="button" data-restore>Restore original</button>
    </div>
    <dl class="masking-results">
        <div class="masking-result">
            <dt>Original</dt>
            <dd data-original>{{ $comparison['Input (fictional name)'] }}</dd>
            <dd>Text before transformation.</dd>
        </div>
        <div class="masking-result">
            <dt>Transformed</dt>
            <dd data-transformed>{{ $comparison['ROT13 output'] }}</dd>
            <dd data-explanation>Shifts English letters by 13 positions. Digits and punctuation stay visible.</dd>
        </div>
        <div class="masking-result">
            <dt>Restored</dt>
            <dd data-restored aria-live="polite">Select Restore original</dd>
            <dd data-verification>See how much effort it takes to recover the input.</dd>
        </div>
    </dl>
    <p class="masking-note">Each method changes the representation of the data. Anyone who knows the method can reverse it. These transformations provide no confidentiality. Text edits stay in the browser.</p>
</section>
<script>
    (() => {
        const workbench = document.getElementById('obfuscation-workbench');
        const input = workbench.querySelector('textarea');
        const select = workbench.querySelector('select');
        const original = workbench.querySelector('[data-original]');
        const transformed = workbench.querySelector('[data-transformed]');
        const restored = workbench.querySelector('[data-restored]');
        const explanation = workbench.querySelector('[data-explanation]');
        const verification = workbench.querySelector('[data-verification]');
        const restoreButton = workbench.querySelector('[data-restore]');

        const rot13 = text => text.replace(/[A-Za-z]/g, letter => {
            const base = letter >= 'a' ? 97 : 65;
            return String.fromCharCode(base + (letter.charCodeAt(0) - base + 13) % 26);
        });
        const reverse = text => Array.from(text).reverse().join('');
        const methods = {
            rot13: {
                encode: rot13,
                decode: rot13,
                description: 'Shifts English letters by 13 positions. Digits and punctuation stay visible.',
            },
            base64: {
                encode: text => btoa(Array.from(new TextEncoder().encode(text), byte => String.fromCharCode(byte)).join('')),
                decode: text => new TextDecoder('utf-8', { ignoreBOM: true }).decode(Uint8Array.from(atob(text), byte => byte.charCodeAt(0))),
                description: 'Represents UTF-8 bytes as printable text. A standard decoder recovers the bytes.',
            },
            reverse: {
                encode: reverse,
                decode: reverse,
                description: 'Reverses the character order. Applying the same operation restores it.',
            },
        };

        let encoded;
        const update = () => {
            const method = methods[select.value];
            encoded = method.encode(input.value);
            original.textContent = input.value || 'Enter demo text';
            transformed.textContent = encoded || 'Waiting for input';
            explanation.textContent = method.description;
            restored.textContent = 'Select Restore original';
            verification.textContent = 'See how much effort it takes to recover the input.';
            restoreButton.disabled = input.value.length === 0;
        };

        input.addEventListener('input', update);
        select.addEventListener('change', update);
        workbench.querySelectorAll('[data-sample]').forEach(button => {
            button.addEventListener('click', () => {
                input.value = button.dataset.sample;
                update();
            });
        });
        restoreButton.addEventListener('click', () => {
            const decoded = methods[select.value].decode(encoded);
            restored.textContent = decoded;
            verification.textContent = decoded === input.value
                ? 'Exact match with the original.'
                : 'The restored value differs from the original.';
        });
        update();
    })();
</script>
