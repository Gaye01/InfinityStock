<aside class="sidebar fixed left-0 top-0 z-50 h-screen w-[90px] flex-col overflow-y-hidden bg-white duration-300 ease-linear hover:w-[290px] dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800">
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between gap-2 px-6 py-5.5 lg:py-6.5 h-[80px]">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4">
            <div class="logo-icon text-brand-600 font-bold text-2xl">IS</div>
            <div class="logo hidden text-gray-800 dark:text-white font-bold text-2xl">InfinityStock</div>
        </a>
    </div>

    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
        <nav class="mt-5 px-4 py-4 lg:mt-9 lg:px-6">
            <!-- Menu Group: Tableau de bord -->
            <div>
                <ul class="mb-6 flex flex-col gap-1.5">
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="menu-item group {{ request()->routeIs('dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span class="menu-item-text hidden">Tableau de bord</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Menu Group: Gestion -->
            <div>
                <h3 class="menu-group-title mb-4 ml-4 text-sm font-semibold text-gray-500 uppercase hidden">
                    Gestion
                </h3>

                <ul class="mb-6 flex flex-col gap-1.5">
                    <!-- Produits -->
                    <li>
                        <a href="{{ route('products.index') }}"
                           class="menu-item group {{ request()->routeIs('products.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('products.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="menu-item-text hidden">Produits</span>
                        </a>
                    </li>

                    <!-- Catégories -->
                    <li>
                        <a href="{{ route('categories.index') }}"
                           class="menu-item group {{ request()->routeIs('categories.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('categories.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="menu-item-text hidden">Catégories</span>
                        </a>
                    </li>

                    <!-- Stock / Mouvements -->
                    <li>
                        <a href="{{ route('stock-movements.index') }}"
                           class="menu-item group {{ request()->routeIs('stock-movements.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('stock-movements.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span class="menu-item-text hidden">Mouvements Stock</span>
                        </a>
                    </li>

                    <!-- Entrepôts -->
                    <li>
                        <a href="{{ route('warehouses.index') }}"
                           class="menu-item group {{ request()->routeIs('warehouses.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('warehouses.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="menu-item-text hidden">Entrepôts</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Menu Group: Tiers -->
            <div>
                <h3 class="menu-group-title mb-4 ml-4 text-sm font-semibold text-gray-500 uppercase hidden">
                    Tiers
                </h3>

                <ul class="mb-6 flex flex-col gap-1.5">
                    <!-- Fournisseurs -->
                    <li>
                        <a href="{{ route('suppliers.index') }}"
                           class="menu-item group {{ request()->routeIs('suppliers.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="h-6 w-6 {{ request()->routeIs('suppliers.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="menu-item-text hidden">Fournisseurs</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</aside>