<script>
    (() => {
        const wholeShillings = (input) => ['price', 'customer_price', 'unit_price', 'amount', 'delivery_fee', 'local_delivery_fee', 'other_district_delivery_fee'].includes(input.name)
            || input.name?.endsWith('[unit_price]');
        const submissionValue = (input) => {
            const raw = input.value.replace(/,/g, '');
            return wholeShillings(input) ? raw.replace(/\.0{1,2}$/, '') : raw;
        };
        const format = (input) => {
            const raw = input.value.replace(/,/g, '').trim();
            const valid = raw === '' || /^\d*(?:\.\d{0,2})?$/.test(raw);
            const fractionalPrice = valid && raw !== '' && wholeShillings(input) && Number(raw) % 1 !== 0;
            input.setCustomValidity(!valid ? 'Enter a non-negative amount with up to two decimal places.'
                : fractionalPrice ? 'Enter a whole UGX amount for selling prices and payments.' : '');
            input.inputMode = 'decimal';
            if (!valid || raw === '') return;

            const caret = input.selectionStart ?? input.value.length;
            const before = input.value.slice(0, caret).replace(/,/g, '').length;
            const [whole, decimals] = raw.split('.');
            const formatted = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',')
                + (decimals === undefined ? '' : '.' + decimals);
            input.value = formatted;
            let nextCaret = 0;
            let characters = 0;
            while (nextCaret < formatted.length && characters < before) {
                if (formatted[nextCaret] !== ',') characters += 1;
                nextCaret += 1;
            }
            if (document.activeElement === input) input.setSelectionRange(nextCaret, nextCaret);
        };
        const initialize = () => document.querySelectorAll('[data-money-input]').forEach(format);
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize);
        else initialize();

        document.addEventListener('input', (event) => {
            if (event.target instanceof HTMLInputElement && event.target.matches('[data-money-input]')) format(event.target);
        }, true);
        document.addEventListener('submit', (event) => {
            if (!(event.target instanceof HTMLFormElement)) return;
            const inputs = event.target.querySelectorAll('[data-money-input]');
            inputs.forEach((input) => { input.value = submissionValue(input); });
            // A cancelled confirmation or an AJAX save keeps its readable display.
            requestAnimationFrame(() => inputs.forEach(format));
        }, true);
        document.addEventListener('formdata', (event) => {
            if (!(event.target instanceof HTMLFormElement)) return;
            event.target.querySelectorAll('[data-money-input]').forEach((input) => {
                if (input.name && !input.disabled) event.formData.set(input.name, submissionValue(input));
            });
        }, true);
    })();
</script>
