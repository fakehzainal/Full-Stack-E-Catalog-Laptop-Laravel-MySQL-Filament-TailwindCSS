<nav class="fixed top-0 w-full z-50 bg-slate-50/70 dark:bg-slate-950/70 backdrop-blur-xl h-20 duration-300 ease-in-out">
    <div class="max-w-[1600px] mx-auto h-full px-8 grid grid-cols-[1fr_auto_1fr] items-center">
        <div class="flex items-center gap-8 min-w-0">
            <a class="text-xl font-black uppercase tracking-tighter text-blue-800 dark:text-blue-200" href="{{ route('home') }}">E-Catalog Laptop</a>
        </div>
        <div class="hidden lg:flex items-center justify-center gap-6">
            @foreach ($navItems as $item)
                @php
                    $isActive = false;
                    $activeClass = "font-['Inter'] tracking-tight text-blue-700 dark:text-blue-400 font-bold border-b-2 border-blue-700 transition-colors";
                    $inactiveClass = "font-['Inter'] tracking-tight text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-300 transition-colors";

                    if (!empty($item['matchRoutes'])) {
                        foreach ((array) $item['matchRoutes'] as $routePattern) {
                            if (request()->routeIs($routePattern)) {
                                $isActive = true;
                                break;
                            }
                        }
                    } elseif (!empty($item['active'])) {
                        $isActive = true;
                    }
                @endphp
                <a
                    class="{{ $isActive ? $activeClass : $inactiveClass }}"
                    data-nav-link
                    data-nav-active-class="{{ $activeClass }}"
                    data-nav-inactive-class="{{ $inactiveClass }}"
                    data-nav-initial-active="{{ $isActive ? 'true' : 'false' }}"
                    href="{{ $item['href'] ?? route('home') }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
        <div class="flex items-center justify-end gap-4">
            <form action="{{ route('catalog.index') }}" class="relative hidden md:block" method="GET">
                @foreach (request()->except(['q', 'page']) as $key => $value)
                    @if (is_array($value))
                        @foreach ($value as $nestedValue)
                            <input name="{{ $key }}[]" type="hidden" value="{{ $nestedValue }}">
                        @endforeach
                    @else
                        <input name="{{ $key }}" type="hidden" value="{{ $value }}">
                    @endif
                @endforeach
                <input
                    class="bg-surface-container-high border-none rounded-full px-6 py-2 pr-14 w-64 h-11 text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none"
                    name="q"
                    placeholder="Search Hardware..."
                    type="search"
                    value="{{ $searchQuery ?? request('q') }}"
                />
                <button aria-label="Search catalog" class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex h-8 w-8 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:text-primary" type="submit">
                    <span class="material-symbols-outlined text-[20px] leading-none">search</span>
                </button>
            </form>
        </div>
    </div>
</nav>
