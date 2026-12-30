const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const { test } = require('node:test');

const template = fs.readFileSync('resources/views/components/admin-money-inputs.blade.php', 'utf8');
const script = template.match(/<script>([\s\S]*?)<\/script>/)[1];

function harness(value, name = 'cost_price') {
    const handlers = {};
    const frames = [];
    class Input {
        constructor() { this.value = value; this.name = name; this.selectionStart = value.length; }
        setCustomValidity(message) { this.error = message; }
        setSelectionRange(start) { this.selectionStart = start; }
        matches() { return true; }
    }
    const input = new Input();
    class Form { querySelectorAll() { return [input]; } }
    const document = {
        activeElement: input,
        readyState: 'complete',
        querySelectorAll: () => [input],
        addEventListener: (name, callback) => { handlers[name] = callback; },
    };
    vm.runInNewContext(script, { document, HTMLInputElement: Input, HTMLFormElement: Form, requestAnimationFrame: (callback) => frames.push(callback) });
    return { input, handlers, form: new Form(), frames };
}

test('loading database decimals preserves their numeric value', () => {
    for (const [raw, expected] of [['280000.00', '280,000.00'], ['280000.75', '280,000.75'], ['0.50', '0.50']]) {
        const { input } = harness(raw);
        assert.equal(input.value, expected);
        assert.equal(Number(input.value.replace(/,/g, '')), Number(raw));
    }
});

test('typing and clearing use separators without multiplying the amount', () => {
    const { input, handlers } = harness('');
    for (const value of ['2', '28', '280', '2800', '28000', '280000', '280000.25', '']) {
        input.value = value;
        input.selectionStart = value.length;
        handlers.input({ target: input });
        assert.equal(input.value.replace(/,/g, ''), value);
    }
});

test('invalid and negative amounts are flagged instead of silently rewritten', () => {
    for (const value of ['-500', '100abc', '25.123', '1.2.3']) {
        const { input } = harness(value);
        assert.equal(input.value, value);
        assert.ok(input.error);
    }
});

test('submission and FormData send the exact unformatted amount', () => {
    const { input, handlers, form, frames } = harness('280000.75');
    assert.equal(input.value, '280,000.75');
    handlers.submit({ target: form });
    assert.equal(input.value, '280000.75');
    frames.forEach((callback) => callback());
    assert.equal(input.value, '280,000.75');
    const data = new Map();
    handlers.formdata({ target: form, formData: data });
    assert.equal(data.get('cost_price'), '280000.75');
});

test('selling prices remain whole UGX while database .00 values submit correctly', () => {
    const { input, handlers, form } = harness('280000.00', 'price');
    assert.equal(input.error, '');
    assert.equal(input.value, '280,000.00');
    handlers.submit({ target: form });
    assert.equal(input.value, '280000');
    const fractional = harness('280000.75', 'price').input;
    assert.ok(fractional.error);
    assert.equal(fractional.value, '280,000.75');
});
