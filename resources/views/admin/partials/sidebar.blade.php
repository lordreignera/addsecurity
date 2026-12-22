@php
    $navigationSections = [
        'Shared commerce' => [
            ['label' => 'Customer orders', 'route' => 'admin.invoices.index', 'pattern' => 'admin.invoices.*', 'icon' => 'invoice', 'permission' => 'invoices.view'],
            ['label' => 'Shared product catalogue', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'icon' => 'products', 'permission' => 'products.view'],
            ['label' => 'Shared inventory', 'route' => 'admin.inventory.index', 'pattern' => 'admin.inventory.*', 'icon' => 'warehouse', 'permission' => 'inventory.view'],
            ['label' => 'Shared storefront banners', 'route' => 'admin.storefront-banners.index', 'pattern' => 'admin.storefront-banners.*', 'icon' => 'website', 'permission' => 'banners.view'],
        ],
        'AddSecurity Systems' => [
            ['label' => 'Security assessment requests', 'route' => 'admin.security-inquiries.index', 'pattern' => 'admin.security-inquiries.*', 'icon' => 'bell', 'permission' => 'admin.dashboard.view'],
        ],
        'Fulfilment network' => [
            ['label' => 'Suppliers', 'route' => 'admin.suppliers.index', 'pattern' => 'admin.suppliers.*', 'icon' => 'suppliers', 'permission' => 'suppliers.view'],
            ['label' => 'Delivery team', 'route' => 'admin.drivers.index', 'pattern' => 'admin.drivers.*', 'icon' => 'drivers', 'permission' => 'drivers.view'],
        ],
        'Business settings' => [
            ['label' => 'Pricing settings', 'route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'tag', 'permission' => 'settings.pricing.manage'],
        ],
        'Access management' => [
            ['label' => 'User accounts', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'user', 'permission' => 'users.view'],
            ['label' => 'Roles', 'route' => 'admin.roles.index', 'pattern' => 'admin.roles.*', 'icon' => 'settings', 'permission' => 'roles.view'],
            ['label' => 'Permissions', 'route' => 'admin.permissions.index', 'pattern' => 'admin.permissions.*', 'icon' => 'lock', 'permission' => 'permissions.view'],
        ],
    ];
    $visibleNavigationSections = collect($navigationSections)->map(fn ($items) => collect($items)->filter(fn ($item) => collect($item['permissions'] ?? [$item['permission']])->contains(fn ($permission) => auth()->user()->can($permission))))->filter(fn ($items) => $items->isNotEmpty());
@endphp

<aside class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-[248px] -translate-x-full flex-col border-r border-red-500/30 bg-[#111111] text-white shadow-2xl transition-[width,transform] duration-200 print:hidden lg:translate-x-0"
    :class="adminMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    <div :class="adminSidebarCollapsed ? 'px-2' : 'px-5'" class="relative flex h-[80px] items-center justify-center border-b border-red-200 border-t-4 border-t-red-600 bg-white">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center">
            <x-addsecurity-logo class="h-14 w-auto object-contain" />
        </a>
        <button type="button" class="absolute right-3 top-1/2 grid size-10 -translate-y-1/2 place-items-center text-[#111111] lg:hidden" aria-label="Close navigation" @click="adminMenuOpen = false">
            <x-ui.icon name="close" />
        </button>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-6">
        <nav class="space-y-1" aria-label="Admin navigation">
            @can('admin.dashboard.view')
                <a href="{{ route('admin.dashboard') }}" title="Dashboard" :class="adminSidebarCollapsed ? 'justify-center px-2' : ''" class="group flex min-h-11 items-center gap-3 rounded-md border px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                    <x-ui.icon name="home" size="size-[18px]" />
                    <span x-show="!adminSidebarCollapsed">Dashboard</span>
                </a>
            @endcan

            @foreach ($visibleNavigationSections as $section => $items)
                <p x-show="!adminSidebarCollapsed" class="{{ $loop->first ? 'mt-6' : 'mt-7' }} px-3 text-[10px] font-extrabold uppercase tracking-wider text-red-200/80">{{ $section }}</p>
                <div class="mt-2 space-y-1">
                    @foreach ($items as $item)
                    @if ($item['route'] === 'admin.inventory.index')
                    <details x-show="!adminSidebarCollapsed" class="group">
                        <summary class="flex min-h-11 cursor-pointer list-none items-center gap-3 rounded-md border px-3 py-2.5 text-sm font-semibold outline-none transition {{ request()->routeIs('admin.inventory.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }} [&::-webkit-details-marker]:hidden">
                            <x-ui.icon name="warehouse" size="size-[18px]" />
                            <span>Inventory</span>
                            @if (($adminNavStats['low_stock'] ?? 0) > 0)
                                <span class="rounded-full bg-red-400 px-2 py-0.5 text-[10px] font-bold text-red-950">{{ $adminNavStats['low_stock'] }}</span>
                            @endif
                            <x-ui.icon name="chevron-down" size="size-4" class="ml-auto transition-transform duration-200 group-open:rotate-180" />
                        </summary>
                        <nav class="mt-2 space-y-1 border-l border-red-500/30 pl-3" aria-label="Inventory navigation">
                            <a href="{{ route('admin.inventory.index') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.inventory.index') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                                <x-ui.icon name="chart" size="size-[17px]" /><span>Stock Overview</span>
                            </a>
                            <a href="{{ route('admin.inventory.warehouse') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.inventory.warehouse') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                                <x-ui.icon name="warehouse" size="size-[17px]" /><span>Warehouse Stock</span>
                            </a>
                            <a href="{{ route('admin.inventory.display') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.inventory.display') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                                <x-ui.icon name="products" size="size-[17px]" /><span>Display Stock</span>
                            </a>
                            <a href="{{ route('admin.inventory.sales') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.inventory.sales') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                                <x-ui.icon name="chart" size="size-[17px]" /><span>Sales History</span>
                            </a>
                        </nav>
                    </details>
                    <a x-show="adminSidebarCollapsed" href="{{ route('admin.inventory.index') }}" title="Inventory" class="group flex min-h-11 items-center justify-center rounded-md border px-2 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.inventory.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                        <x-ui.icon name="warehouse" size="size-[18px]" />
                    </a>
                    @elseif ($item['route'] === 'admin.reports.profit')
                    <details x-show="!adminSidebarCollapsed" class="group">
                        <summary class="flex min-h-11 cursor-pointer list-none items-center gap-3 rounded-md border px-3 py-2.5 text-sm font-semibold outline-none transition {{ request()->routeIs('admin.reports.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }} [&::-webkit-details-marker]:hidden">
                            <x-ui.icon name="chart" size="size-[18px]" />
                            <span>Reports</span>
                            <x-ui.icon name="chevron-down" size="size-4" class="ml-auto transition-transform duration-200 group-open:rotate-180" />
                        </summary>
                        <nav class="mt-2 space-y-1 border-l border-red-500/30 pl-3" aria-label="Reports navigation">
                            @can('reports.profit.view')
                                <a href="{{ route('admin.reports.profit') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.reports.profit') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="chart" size="size-[17px]" /><span>Profit Report</span></a>
                                <a href="{{ route('admin.reports.delivery-fees') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.reports.delivery-fees') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="invoice" size="size-[17px]" /><span>Delivery Fees</span></a>
                            @endcan
                            @can('reports.performance.view')
                                <a href="{{ route('admin.reports.driver-performance') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.reports.driver-performance*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="drivers" size="size-[17px]" /><span>Driver Performance</span></a>
                                <a href="{{ route('admin.reports.supplier-performance') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.reports.supplier-performance*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="suppliers" size="size-[17px]" /><span>Supplier Performance</span></a>
                            @endcan
                            @can('reports.driver-payouts.view')
                                <a href="{{ route('admin.reports.driver-payouts') }}" class="flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.reports.driver-payouts*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="invoice" size="size-[17px]" /><span>Driver Payouts</span></a>
                            @endcan
                        </nav>
                    </details>
                    <a x-show="adminSidebarCollapsed" href="{{ auth()->user()->can('reports.profit.view') ? route('admin.reports.profit') : (auth()->user()->can('reports.performance.view') ? route('admin.reports.driver-performance') : route('admin.reports.driver-payouts')) }}" title="Reports" class="group flex min-h-11 items-center justify-center rounded-md border px-2 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}"><x-ui.icon name="chart" size="size-[18px]" /></a>
                    @else
                    <a href="{{ route($item['route']) }}" :class="adminSidebarCollapsed ? 'justify-center px-2' : ''" title="{{ $item['label'] }}"
                        class="group flex min-h-11 items-center gap-3 rounded-md border px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs($item['pattern']) ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                        <x-ui.icon :name="$item['icon']" size="size-[18px]" />
                        <span x-show="!adminSidebarCollapsed">{{ $item['label'] }}</span>
                        @if (isset($item['badge']) && ($adminNavStats[$item['badge']] ?? 0) > 0)
                            <span x-show="!adminSidebarCollapsed" class="ml-auto rounded-full {{ $item['badge'] === 'low_stock' ? 'bg-red-400 text-red-950' : 'bg-red-300 text-red-950' }} px-2 py-0.5 text-[10px] font-bold">{{ $adminNavStats[$item['badge']] }}</span>
                        @endif
                    </a>
                    @endif
                    @endforeach
                </div>
            @endforeach
        </nav>

        @canany(['admin.dashboard.view', 'users.view', 'roles.view', 'permissions.view'])
            <p x-show="!adminSidebarCollapsed" class="mt-7 px-3 text-[10px] font-extrabold uppercase tracking-wider text-red-200/80">Administration</p>
        @endcanany

        @canany(['users.view', 'roles.view', 'permissions.view'])
            <details x-show="!adminSidebarCollapsed" class="group mt-2">
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-md px-3 text-[11px] font-bold uppercase text-red-200/80 outline-none transition hover:text-red-100 focus-visible:ring-2 focus-visible:ring-red-300 [&::-webkit-details-marker]:hidden">
                    <span>User management</span>
                    <x-ui.icon name="chevron-down" size="size-4" class="transition-transform duration-200 group-open:rotate-180" />
                </summary>
                <nav class="mt-3 space-y-1 border-l border-red-500/30 pl-3" aria-label="User management navigation">
                    @can('users.view')
                        <a href="{{ route('admin.users.index') }}" class="group flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.users.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                            <x-ui.icon name="user" size="size-[17px]" /><span>Users</span>
                        </a>
                    @endcan
                    @can('roles.view')
                        <a href="{{ route('admin.roles.index') }}" class="group flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.roles.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                            <x-ui.icon name="lock" size="size-[17px]" /><span>Roles</span>
                        </a>
                    @endcan
                    @can('permissions.view')
                        <a href="{{ route('admin.permissions.index') }}" class="group flex min-h-10 items-center gap-3 rounded-md border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.permissions.*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                            <x-ui.icon name="key" size="size-[17px]" /><span>Permissions</span>
                        </a>
                    @endcan
                </nav>
            </details>
        @endcanany

        @can('admin.dashboard.view')
            <a href="{{ route('user-guide') }}" :class="adminSidebarCollapsed ? 'justify-center px-2' : ''" title="User guide" class="mt-2 flex min-h-11 items-center gap-3 rounded-md border px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('user-guide*') ? 'border-red-300 bg-white text-[#111111] shadow-sm' : 'border-transparent text-slate-100 hover:border-red-500/50 hover:bg-red-500/10 hover:text-white' }}">
                <x-ui.icon name="file" size="size-[18px]" />
                <span x-show="!adminSidebarCollapsed">User guide</span>
            </a>
        @endcan

        <p x-show="!adminSidebarCollapsed" class="mt-8 px-3 text-[11px] font-bold uppercase text-red-200/80">Public store</p>
        <a href="{{ route('website.home') }}" target="_blank" title="View Website" :class="adminSidebarCollapsed ? 'justify-center px-2' : ''" class="mt-3 flex min-h-11 items-center gap-3 rounded-md border border-transparent px-3 py-2.5 text-sm font-semibold text-slate-100 transition hover:border-red-500/50 hover:bg-red-500/10 hover:text-white">
            <x-ui.icon name="website" size="size-[18px]" />
            <span x-show="!adminSidebarCollapsed">View Website</span>
            <x-ui.icon x-show="!adminSidebarCollapsed" name="external" size="size-4" class="ml-auto opacity-70" />
        </a>
    </div>

    <div class="border-t border-red-500/30 bg-[#111111] p-3">
        <div class="flex items-center gap-3" :class="adminSidebarCollapsed ? 'justify-center' : ''">
            <div class="grid size-10 shrink-0 place-items-center rounded-full border border-red-200 bg-red-400 text-sm font-extrabold text-[#111111]">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div x-show="!adminSidebarCollapsed" class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-red-200">{{ str(auth()->user()->getRoleNames()->first() ?? 'Administrator')->replace('-', ' ')->title() }}</p>
            </div>
            <button type="button" class="hidden size-9 shrink-0 place-items-center rounded-md text-red-100 transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-red-300 lg:grid" @click="adminSidebarCollapsed = !adminSidebarCollapsed" :aria-expanded="(!adminSidebarCollapsed).toString()" :aria-label="adminSidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'" :title="adminSidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'">
                <x-ui.icon name="chevron-down" size="size-4" class="-rotate-90 transition-transform" x-bind:class="adminSidebarCollapsed ? 'rotate-90' : ''" />
            </button>
        </div>
    </div>
</aside>
