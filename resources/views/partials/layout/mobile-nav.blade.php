@php
    $resolvedMobileItems = collect($navItems ?? [])
        ->take(4)
        ->map(function (array $item) {
            $icon = match (strtolower($item['label'] ?? '')) {
                'home' => 'home',
                'catalog' => 'laptop_mac',
                'brand' => 'sell',
                'category' => 'grid_view',
                default => 'menu',
            };

            $isActive = false;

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

            return [
                'label' => $item['label'] ?? 'Menu',
                'icon' => $item['icon'] ?? $icon,
                'href' => $item['href'] ?? route('home'),
                'active' => $isActive,
            ];
        })
        ->values();

    $items = $resolvedMobileItems->isNotEmpty()
        ? $resolvedMobileItems
        : collect($mobileNavItems ?? []);
@endphp

<div class="fixed bottom-0 left-0 w-full flex justify-around items-center px-4 pb-5 pt-2 bg-slate-50/70 dark:bg-slate-950/70 backdrop-blur-xl z-50 rounded-t-3xl md:hidden shadow-[0_-10px_40px_rgba(0,0,0,0.05)]">
    @foreach ($items as $item)
        @php
            $activeClass = "flex min-w-0 flex-1 flex-col items-center justify-center bg-blue-600 text-white rounded-2xl px-2 py-3 mb-2 scale-95 active:scale-90 transition-transform";
            $inactiveClass = "flex min-w-0 flex-1 flex-col items-center justify-center text-slate-400 dark:text-slate-500 px-2 py-3 scale-95 active:scale-90 transition-transform hover:text-blue-500 relative";
            $isActive = !empty($item['active']);
        @endphp
        <a
            class="{{ $isActive ? $activeClass : $inactiveClass }}"
            data-nav-link
            data-nav-active-class="{{ $activeClass }}"
            data-nav-inactive-class="{{ $inactiveClass }}"
            data-nav-initial-active="{{ $isActive ? 'true' : 'false' }}"
            href="{{ $item['href'] ?? '#' }}"
        >
            <span class="material-symbols-outlined" data-icon="{{ $item['icon'] }}">{{ $item['icon'] }}</span>
            <span class="font-['Inter'] text-[10px] font-semibold uppercase tracking-widest text-center">{{ $item['label'] }}</span>
            @if (!empty($item['hasIndicator']))
                <span class="absolute top-1 right-1 w-2 h-2 bg-primary rounded-full"></span>
            @endif
        </a>
    @endforeach
</div>
