@once
    @push('styles')
        <style>
            #product-image-viewer { width: 96vw; max-width: 1600px; height: 92vh; height: 92dvh; max-height: 96vh; padding: 0; border: 0; border-radius: 12px; background: #fff; color: #111; }
            #product-image-viewer::backdrop { background: rgb(0 0 0 / 75%); }
            #product-image-viewer[open] { display: flex; flex-direction: column; }
            .product-image-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #e2e8f0; }
            .product-image-toolbar h2 { margin: 0; font-size: 16px; font-weight: 700; overflow-wrap: anywhere; flex: 1 1 200px; }
            .product-image-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
            .product-image-controls button { min-width: 44px; min-height: 44px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; font-weight: 700; background: #fff; }
            .product-image-controls button:hover { background: #f1f5f9; }
            .product-image-controls button:focus-visible { outline: 2px solid #b91c1c; outline-offset: 2px; }
            .product-image-controls button:disabled { opacity: .4; cursor: not-allowed; }
            .product-image-controls output { min-width: 52px; text-align: center; font-size: 14px; }
            .product-image-stage { flex: 1; min-height: 0; overflow: auto; background: #f1f5f9; overscroll-behavior: contain; }
            .product-image-canvas { display: grid; place-items: center; min-width: 100%; min-height: 100%; width: max-content; height: max-content; padding: 16px; box-sizing: border-box; }
            .product-image-canvas img { display: block; max-width: none; object-fit: contain; }
            .product-image-canvas img[hidden] { display: none; }
            .product-image-help { margin: 0; padding: 10px 16px; border-top: 1px solid #e2e8f0; color: #475569; font-size: 12px; }
        </style>
    @endpush

    <dialog id="product-image-viewer" aria-labelledby="product-image-title" aria-describedby="product-image-help">
        <header class="product-image-toolbar">
            <h2 id="product-image-title">Product image</h2>
            <div class="product-image-controls">
                <button type="button" data-image-zoom-out aria-label="Zoom out">&minus;</button>
                <output data-image-zoom-level aria-live="polite">100%</output>
                <button type="button" data-image-zoom-in aria-label="Zoom in">+</button>
                <button type="button" data-image-fit>Fit</button>
                <button type="button" data-image-close aria-label="Close image viewer" autofocus>Close &times;</button>
            </div>
        </header>
        <div class="product-image-stage" tabindex="0" aria-label="Product image. Scroll to explore when zoomed in.">
            <div class="product-image-canvas">
                <img data-image-preview alt="" hidden>
                <p data-image-message role="status">Loading image&hellip;</p>
            </div>
        </div>
        <p id="product-image-help" class="product-image-help">Use + and &minus; to zoom. Scroll to explore the enlarged image. Select Fit to reset, or press Escape to close.</p>
    </dialog>

    @push('scripts')
        <script>
            (() => {
                const dialog = document.getElementById('product-image-viewer');
                const stage = dialog.querySelector('.product-image-stage');
                const preview = dialog.querySelector('[data-image-preview]');
                const message = dialog.querySelector('[data-image-message]');
                const zoomIn = dialog.querySelector('[data-image-zoom-in]');
                const zoomOut = dialog.querySelector('[data-image-zoom-out]');
                const fit = dialog.querySelector('[data-image-fit]');
                const level = dialog.querySelector('[data-image-zoom-level]');
                let zoom = 1;
                let ready = false;
                let trigger;
                let previousOverflow;

                const render = () => {
                    zoomIn.disabled = !ready || zoom >= 4;
                    zoomOut.disabled = !ready || zoom <= 0.5;
                    fit.disabled = !ready;
                    level.textContent = `${Math.round(zoom * 100)}%`;
                    if (!ready) return;
                    const scale = Math.min(
                        Math.max(1, stage.clientWidth - 32) / preview.naturalWidth,
                        Math.max(1, stage.clientHeight - 32) / preview.naturalHeight,
                        1,
                    );
                    preview.style.width = `${Math.max(1, preview.naturalWidth * scale * zoom)}px`;
                    preview.style.height = `${Math.max(1, preview.naturalHeight * scale * zoom)}px`;
                };
                const setZoom = (value) => {
                    zoom = Math.min(4, Math.max(0.5, value));
                    render();
                };
                zoomIn.addEventListener('click', () => setZoom(zoom + 0.25));
                zoomOut.addEventListener('click', () => setZoom(zoom - 0.25));
                fit.addEventListener('click', () => {
                    setZoom(1);
                    stage.scrollTo(0, 0);
                });
                dialog.querySelector('[data-image-close]').addEventListener('click', () => dialog.close());
                dialog.addEventListener('click', (event) => {
                    if (event.target !== dialog) return;
                    const bounds = dialog.getBoundingClientRect();
                    if (event.clientX < bounds.left || event.clientX > bounds.right
                        || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
                });
                dialog.addEventListener('keydown', (event) => {
                    if (!ready) return;
                    if (['+', '=', '-'].includes(event.key)) {
                        event.preventDefault();
                        setZoom(zoom + (event.key === '-' ? -0.25 : 0.25));
                    }
                });
                preview.addEventListener('load', () => {
                    ready = true;
                    message.hidden = true;
                    preview.hidden = false;
                    render();
                });
                preview.addEventListener('error', () => {
                    ready = false;
                    preview.hidden = true;
                    message.hidden = false;
                    message.textContent = 'This image could not be loaded. Close the viewer and try again.';
                    render();
                });
                document.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-product-image]');
                    if (!button) return;
                    trigger = button;
                    zoom = 1;
                    ready = false;
                    preview.hidden = true;
                    preview.removeAttribute('src');
                    message.hidden = false;
                    message.textContent = 'Loading image…';
                    dialog.querySelector('#product-image-title').textContent = button.dataset.productName;
                    preview.alt = button.dataset.productName;
                    previousOverflow = document.body.style.overflow;
                    dialog.showModal();
                    document.body.style.overflow = 'hidden';
                    stage.scrollTo(0, 0);
                    render();
                    preview.src = button.dataset.productImage;
                });
                dialog.addEventListener('close', () => {
                    document.body.style.overflow = previousOverflow;
                    trigger?.focus();
                });
                new ResizeObserver(() => { if (dialog.open) render(); }).observe(stage);
            })();
        </script>
    @endpush
@endonce
