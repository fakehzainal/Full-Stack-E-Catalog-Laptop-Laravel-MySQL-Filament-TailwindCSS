@extends('layouts.catalog', [
    'title' => 'Kategori Laptop | E-Catalog Laptop',
    'navItems' => [
        ['label' => 'Home', 'href' => route('home'), 'matchRoutes' => ['home']],
        ['label' => 'Catalog', 'href' => route('catalog.index'), 'matchRoutes' => ['catalog.index', 'laptops.show']],
        ['label' => 'Brand', 'href' => route('brands.index'), 'matchRoutes' => ['brands.index']],
        ['label' => 'Category', 'href' => route('categories.index'), 'matchRoutes' => ['categories.index']],
    ],
    'mobileNavItems' => [
        ['label' => 'Catalog', 'icon' => 'laptop_mac', 'href' => route('catalog.index')],
        ['label' => 'Search', 'icon' => 'search', 'href' => route('categories.index'), 'active' => true],
        ['label' => 'Saved', 'icon' => 'bookmark', 'href' => route('categories.index')],
        ['label' => 'Cart', 'icon' => 'shopping_cart', 'href' => route('catalog.index'), 'hasIndicator' => true],
    ],
])

@section('content')
    <main class="pt-20 lg:pt-8 pb-24">
        <header class="mb-20 max-w-[1600px] mx-auto px-8">
            <div class="max-w-3xl">
                <p class="text-tertiary font-label font-bold tracking-widest text-[0.75rem] uppercase mb-4">ARCHITECTURAL SELECTION</p>
                <h1 class="text-on-surface font-headline font-black text-6xl md:text-7xl tracking-tighter leading-none mb-6">
                    Define Your <span class="text-primary">Workflow</span>
                </h1>
                <p class="text-on-surface-variant text-base md:text-lg max-w-xl leading-relaxed">
                    Precision engineering meets specialized intent. Select the architectural core that aligns with your professional, creative, or gaming requirements.
                </p>
            </div>
        </header>

        <div class="max-w-[1600px] mx-auto px-8 grid grid-cols-1 md:grid-cols-12 gap-6">
            @php
                $featured = $categories->first();
                $sidecards = $categories->slice(1, 4)->values();
                $bottom = $categories->slice(5, 1)->first();
            @endphp

            @if ($featured)
                <div class="md:col-span-8 bg-surface-container-lowest overflow-hidden flex flex-col md:flex-row group transition-all duration-500 hover:shadow-[0px_20px_40px_rgba(19,27,46,0.06)]">
                    <div class="md:w-1/2 relative h-64 md:h-auto overflow-hidden">
                        <img alt="{{ $featured['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="{{ $featured['title'] }}" src="{{ $featured['image'] }}"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-on-background/40 to-transparent md:hidden"></div>
                    </div>
                    <div class="md:w-1/2 p-8 flex flex-col justify-center">
                        <span class="text-tertiary text-xs font-bold tracking-widest uppercase mb-2">{{ $featured['label'] }}</span>
                        <h2 class="text-3xl font-bold tracking-tight mb-4">{{ $featured['title'] }}</h2>
                        <p class="text-on-surface-variant text-base mb-8">{{ $featured['description'] }}</p>
                        <a class="bg-gradient-to-br from-primary to-primary-container text-on-primary font-medium py-3 px-8 rounded-full w-fit hover:opacity-90 transition-all flex items-center gap-2" href="{{ $featured['catalog_url'] }}">
                            View Category <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            @endif

            @foreach ($sidecards as $category)
                <div class="md:col-span-4 bg-surface-container-lowest flex flex-col group transition-all duration-500 hover:shadow-[0px_20px_40px_rgba(19,27,46,0.06)]">
                    <div class="h-64 relative overflow-hidden">
                        <img alt="{{ $category['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="{{ $category['title'] }}" src="{{ $category['image'] }}"/>
                    </div>
                    <div class="p-8 flex flex-col {{ $loop->first ? 'flex-grow' : '' }}">
                        <span class="text-tertiary text-xs font-bold tracking-widest uppercase mb-2">{{ $category['label'] }}</span>
                        <h2 class="text-2xl font-bold tracking-tight mb-3">{{ $category['title'] }}</h2>
                        <p class="text-on-surface-variant text-base mb-6">{{ $category['description'] }}</p>
                        <div class="{{ $loop->first ? 'mt-auto' : '' }}">
                            <a class="{{ $loop->first ? 'text-primary font-bold hover:underline underline-offset-4 transition-all inline-flex items-center gap-2' : 'bg-surface-container-high text-on-surface font-medium py-2 px-6 rounded-full hover:bg-surface-container-highest transition-colors inline-flex items-center gap-2' }}" href="{{ $category['catalog_url'] }}">
                                {{ $loop->first ? 'Explore Series' : 'View Specs' }}
                                @if ($loop->first)
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($bottom)
                <div class="md:col-span-12 bg-surface-container-low flex flex-col md:flex-row group transition-all duration-500">
                    <div class="md:w-3/5 p-12 flex flex-col justify-center">
                        <span class="text-tertiary text-xs font-bold tracking-widest uppercase mb-2">{{ $bottom['label'] }}</span>
                        <h2 class="text-4xl font-bold tracking-tight mb-4">{{ $bottom['title'] }}</h2>
                        <p class="text-on-surface-variant text-base mb-8 max-w-lg">{{ $bottom['description'] }}</p>
                        <div class="flex gap-4">
                            <a class="bg-gradient-to-br from-primary to-primary-container text-on-primary font-medium py-3 px-8 rounded-full hover:opacity-90 transition-all" href="{{ $bottom['catalog_url'] }}">View Category</a>
                            <a class="bg-surface-container-lowest text-on-surface font-medium py-3 px-8 rounded-full hover:bg-white transition-colors" href="{{ route('catalog.index') }}">Compare Models</a>
                        </div>
                    </div>
                    <div class="md:w-2/5 relative h-80 md:h-auto overflow-hidden">
                        <img alt="{{ $bottom['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="{{ $bottom['title'] }}" src="{{ $bottom['image'] }}"/>
                    </div>
                </div>
            @endif
        </div>

        <section class="mt-32 max-w-[1600px] mx-auto px-8 flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 order-2 md:order-1">
                <div class="relative rounded-xl overflow-hidden shadow-2xl">
                    <img alt="Technical core category" class="w-full aspect-video object-cover" data-alt="Technical core category" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUYaSuzJ-iPKJGvaaZZ5e2h7vmWnPuaFdMWYpsALAZxkv0b1gJ_la1iR6KtE0Z_HzG4MqFehzBlxgBM7tKb_58VIOZ6nGZDLMDFMaqfHCV0f-P8iqqJX8almkpcJMCZ0YiDZ8Wd3isQTOoFLxKyrYLKzhoaK8x3XzTo2ZbPPeTl-yUAmC8-oUUkjX8X30hDDD_fhiwRq6f43T4-YRbWjk2rNdIRI9WEQEEtx-qKK-yL9x9ASgkeUVsio3gg7H_2ShQFh5Fg8glbwI"/>
                    <div class="absolute top-8 left-8 bg-surface/80 backdrop-blur-md p-6 rounded-lg max-w-xs">
                        <h4 class="text-primary font-bold text-xs tracking-widest uppercase mb-2">TECHNICAL CORE</h4>
                        <p class="text-on-surface text-sm font-medium">Equipped with the latest Silicon Core architectures for unprecedented thermal regulation.</p>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 order-1 md:order-2">
                <h3 class="font-headline font-extrabold text-4xl mb-6 leading-tight">Engineered with Architectural Integrity.</h3>
                <p class="text-on-surface-variant text-base leading-relaxed mb-8">Every category represents a curated selection of hardware tuned to specific thermal and power profiles. Our editorial approach ensures you receive the exact machine for your unique digital blueprint.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-surface-container-low rounded-lg">
                        <span class="block text-2xl font-bold text-primary">0%</span>
                        <span class="text-xs text-on-surface-variant uppercase tracking-widest">Throttling Tolerance</span>
                    </div>
                    <div class="p-4 bg-surface-container-low rounded-lg">
                        <span class="block text-2xl font-bold text-primary">24h</span>
                        <span class="text-xs text-on-surface-variant uppercase tracking-widest">Global Support</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
