<script>
    (() => {
        const formatUgx = (amount) => `UGX ${Number(amount || 0).toLocaleString('en-US')}`;
        document.querySelectorAll('[data-home-delivery]').forEach((container) => {
            const subtotal = Number(container.dataset.subtotal || 0);
            const suppliers = JSON.parse(container.dataset.supplierFees || '[]');
            const district = container.querySelector('[data-delivery-district]');
            const feeText = container.querySelector('[data-delivery-fee]');
            const totalText = container.querySelector('[data-grand-total]');
            const update = () => {
                const name = district?.selectedOptions?.[0]?.dataset.district || '';
                const fee = suppliers.reduce((sum, supplier) => sum + (
                    String(supplier.district || '').toLowerCase() === name.toLowerCase()
                        ? Number(supplier.local_fee || 0)
                        : Number(supplier.other_fee || 0)
                ), 0);
                if (feeText) feeText.textContent = formatUgx(fee);
                if (totalText) totalText.textContent = formatUgx(subtotal + fee);
            };
            district?.addEventListener('change', update);
            update();
        });
    })();
</script>
