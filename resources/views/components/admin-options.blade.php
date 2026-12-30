@props(['id', 'label' => 'Row options'])

<button type="button" popovertarget="{{ $id }}" aria-controls="{{ $id }}" aria-expanded="false" aria-label="{{ $label }}" data-admin-options-trigger class="inline-flex min-h-10 items-center gap-2 rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:border-red-400 hover:text-red-700 focus:ring-2 focus:ring-red-600">
    Options <x-ui.icon name="chevron-down" size="size-4" />
</button>
<div id="{{ $id }}" popover="auto" class="admin-options-panel" aria-label="{{ $label }}">
    {{ $slot }}
</div>

@once
    @push('styles')
        <style>
            .admin-options-panel { position: fixed; inset: auto; margin: 0; width: 210px; max-width: calc(100vw - 16px); max-height: calc(100dvh - 16px); overflow-y: auto; padding: 6px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; color: #334155; box-shadow: 0 12px 32px rgb(15 23 42 / 18%); }
            .admin-options-panel button, .admin-options-panel a { display: flex; align-items: center; gap: 8px; width: 100%; min-height: 42px; padding: 10px 12px; border-radius: 5px; text-align: left; font-size: 13px; font-weight: 600; text-decoration: none; }
            .admin-options-panel button:hover:not(:disabled), .admin-options-panel a:hover { background: #f1f5f9; }
            .admin-options-panel button:focus-visible, .admin-options-panel a:focus-visible { outline: 2px solid #b91c1c; outline-offset: -2px; }
            .admin-options-panel button:disabled { color: #94a3b8; cursor: not-allowed; }
            .admin-options-panel .admin-options-danger { color: #b91c1c; }
            .admin-options-panel .admin-options-danger:hover { background: #fff1f2; }
            .admin-options-panel form { margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0; }
        </style>
    @endpush
    @push('scripts')
        <script>
            (() => {
                let active;
                const position = (button, panel) => {
                    const bounds = button.getBoundingClientRect();
                    const viewportHeight = window.innerHeight;
                    const width = panel.offsetWidth;
                    const height = panel.offsetHeight;
                    panel.style.left = `${Math.max(8, Math.min(bounds.right - width, window.innerWidth - width - 8))}px`;
                    const below = bounds.bottom + 6;
                    const top = below + height <= viewportHeight - 8 ? below : bounds.top - height - 6;
                    panel.style.top = `${Math.max(8, Math.min(top, viewportHeight - height - 8))}px`;
                };
                document.querySelectorAll('[data-admin-options-trigger]').forEach((button) => {
                    const panel = document.getElementById(button.getAttribute('popovertarget'));
                    const items = () => [...panel.querySelectorAll('a[href], button:not(:disabled)')];
                    panel.addEventListener('toggle', () => {
                        const open = panel.matches(':popover-open');
                        button.setAttribute('aria-expanded', String(open));
                        if (open) {
                            active = { button, panel };
                            position(button, panel);
                        } else if (active?.panel === panel) active = null;
                    });
                    button.addEventListener('keydown', (event) => {
                        if (!['ArrowDown', 'ArrowUp'].includes(event.key)) return;
                        event.preventDefault();
                        panel.showPopover();
                        position(button, panel);
                        const options = items();
                        (event.key === 'ArrowDown' ? options[0] : options.at(-1))?.focus();
                    });
                    panel.addEventListener('keydown', (event) => {
                        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
                        event.preventDefault();
                        const options = items();
                        if (!options.length) return;
                        const current = options.indexOf(document.activeElement);
                        const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1
                            : (current + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
                        options[next].focus();
                    });
                    panel.addEventListener('click', (event) => {
                        if (event.target.closest('a[href], button:not(:disabled)')) panel.hidePopover();
                    });
                });
                const reposition = () => { if (active) position(active.button, active.panel); };
                window.addEventListener('resize', reposition);
                document.addEventListener('scroll', reposition, { capture: true, passive: true });
            })();
        </script>
    @endpush
@endonce
