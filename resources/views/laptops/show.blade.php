@extends('layouts.catalog', [
    'title' => $laptop['name'] . ' | E-Catalog Laptop',
    'navItems' => [
        ['label' => 'Home', 'href' => route('home'), 'matchRoutes' => ['home']],
        ['label' => 'Catalog', 'href' => route('catalog.index'), 'matchRoutes' => ['catalog.index', 'laptops.show']],
        ['label' => 'Brand', 'href' => route('brands.index'), 'matchRoutes' => ['brands.index']],
        ['label' => 'Category', 'href' => route('categories.index'), 'matchRoutes' => ['categories.index']],
    ],
    'mobileNavItems' => [
        ['label' => 'Catalog', 'icon' => 'laptop_mac', 'href' => route('catalog.index'), 'active' => true],
        ['label' => 'Search', 'icon' => 'search', 'href' => route('catalog.index')],
        ['label' => 'Saved', 'icon' => 'bookmark', 'href' => route('catalog.index')],
        ['label' => 'Cart', 'icon' => 'shopping_cart', 'href' => route('catalog.index'), 'hasIndicator' => true],
    ],
])

@section('content')
    <div class="max-w-[1600px] mx-auto px-8 py-6 lg:py-6">
        <nav class="flex items-center gap-3 text-on-surface-variant font-label text-xs uppercase tracking-widest">
            @foreach ($laptop['breadcrumbs'] as $crumb)
                <a class="hover:text-primary transition-colors" href="{{ $crumb['href'] }}">{{ $crumb['label'] }}</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            @endforeach
            <span class="text-on-surface font-bold">{{ $laptop['name'] }}</span>
        </nav>
    </div>

    <section class="max-w-[1600px] mx-auto px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 mb-32 items-center">
        <div class="lg:col-span-7 relative lg:pr-6">
            <div class="absolute -inset-10 bg-surface-container-low rounded-3xl -z-10 -rotate-1"></div>
            <img alt="{{ $laptop['alt'] }}" class="w-full h-auto object-cover transform hover:scale-[1.02] transition-transform duration-700 rounded-[2rem]" data-alt="{{ $laptop['alt'] }}" src="{{ $laptop['image'] }}"/>
            <div class="absolute bottom-8 left-8 right-8 bg-surface-variant/40 backdrop-blur-md p-6 rounded-xl border border-white/10 hidden md:block">
                <div class="flex justify-between items-center gap-6">
                    @foreach ($laptop['feature_stats'] as $stat)
                        <div class="{{ $loop->last ? 'text-right' : '' }}">
                            <span class="block text-[10px] uppercase tracking-tighter text-on-surface-variant font-bold mb-1">{{ $stat['label'] }}</span>
                            <span class="text-lg font-black text-on-surface">{{ $stat['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="lg:col-span-5 flex flex-col items-start lg:pl-4">
            <span class="inline-block px-3 py-1 bg-primary-fixed text-on-primary-fixed text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">
                {{ $laptop['badge_label'] }}
            </span>
            <h1 class="text-5xl lg:text-7xl font-black tracking-tighter text-on-surface mb-6 leading-none">
                {{ $laptop['name'] }}
            </h1>
            <p class="text-on-surface-variant text-lg font-light leading-relaxed mb-8 max-w-md">
                {{ $laptop['description'] }}
            </p>
            <div class="mb-10">
                <span class="text-3xl font-black text-primary tracking-tighter">{{ $laptop['price'] }}</span>
                <span class="block text-xs text-on-surface-variant font-medium mt-1">{{ $laptop['color_label'] }}</span>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 w-full">
                <button class="flex-1 py-5 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold uppercase tracking-widest text-xs hover:shadow-xl transition-all active:scale-95">
                    Add to Cart
                </button>
                <a class="flex-1 py-5 bg-surface-container-high text-on-surface rounded-full font-bold uppercase tracking-widest text-xs hover:bg-surface-container-highest transition-all flex items-center justify-center gap-2" href="{{ route('catalog.index') }}">
                    <span class="material-symbols-outlined text-sm">compare_arrows</span>
                    Compare
                </a>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-24 mb-32">
        <div class="max-w-[1600px] mx-auto px-8">
            <div class="mb-16">
                <h2 class="text-xs font-black uppercase tracking-[0.3em] text-primary mb-4">Precision Engineering</h2>
                <p class="text-3xl font-bold text-on-surface tracking-tight">Spesifikasi inti dari {{ $laptop['name'] }}.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach ($specHighlights as $spec)
                    <div class="{{ $spec['span'] ?? '' }} bg-surface-container-lowest p-10 rounded-3xl flex flex-col justify-between {{ $spec['minHeight'] ?? '' }}">
                        <span class="material-symbols-outlined text-4xl {{ $spec['accent'] }} mb-4">{{ $spec['icon'] }}</span>
                        <div>
                            <h3 class="text-2xl font-black tracking-tight mb-2">{{ $spec['title'] }}</h3>
                            <p class="text-on-surface-variant text-sm font-medium">{{ $spec['description'] }}</p>
                        </div>
                    </div>
                @endforeach
                <div class="md:col-span-4 bg-surface-container-lowest p-10 rounded-3xl flex flex-col md:flex-row items-center gap-12">
                    <div class="flex-1">
                        <h3 class="text-4xl font-black tracking-tighter mb-4">{{ $laptop['display_panel']['title'] }}</h3>
                        <p class="text-on-surface-variant leading-relaxed mb-6">{{ $laptop['display_panel']['description'] }}</p>
                        <div class="flex gap-8">
                            @foreach ($laptop['display_panel']['stats'] as $stat)
                                <div>
                                    <span class="block text-[10px] uppercase font-bold text-primary tracking-widest">{{ $stat['label'] }}</span>
                                    <span class="text-xl font-bold">{{ $stat['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex-1 w-full h-64 bg-surface-container-low rounded-2xl overflow-hidden">
                        <img alt="Display detail {{ $laptop['name'] }}" class="w-full h-full object-cover" data-alt="Display detail {{ $laptop['name'] }}" src="{{ $laptop['display_panel']['image'] }}"/>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1600px] mx-auto px-8 mb-32">
        <h2 class="text-2xl font-black tracking-tighter mb-12 border-b border-outline-variant/20 pb-6">Technical Breakdown</h2>
        <div class="max-w-4xl space-y-0">
            @foreach ($technicalSpecs as $spec)
                <div class="grid grid-cols-3 py-6 {{ $loop->last ? '' : 'border-b border-outline-variant/10' }}">
                    <span class="text-xs uppercase font-bold tracking-widest text-on-surface-variant">{{ $spec['label'] }}</span>
                    <span class="col-span-2 text-sm font-medium">{{ $spec['value'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    @if ($relatedLaptops->isNotEmpty())
        <section class="max-w-[1600px] mx-auto px-8 mb-32">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-xs font-black uppercase tracking-[0.3em] text-primary mb-4">More Precision</h2>
                    <p class="text-3xl font-bold text-on-surface tracking-tight">Laptop lain yang layak dibandingkan.</p>
                </div>
                <a class="text-xs font-bold uppercase tracking-widest text-primary border-b border-primary pb-1 hover:text-primary-container transition-colors" href="{{ route('catalog.index') }}">View Catalog</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($relatedLaptops as $relatedLaptop)
                    <a class="group block" href="{{ $relatedLaptop['detail_url'] }}">
                        <div class="bg-surface-container-lowest p-8 rounded-3xl mb-6 relative overflow-hidden transition-all group-hover:shadow-xl">
                            <img alt="{{ $relatedLaptop['alt'] }}" class="w-full h-48 object-contain mb-6 transform group-hover:scale-105 transition-transform duration-500" data-alt="{{ $relatedLaptop['alt'] }}" src="{{ $relatedLaptop['image'] }}"/>
                            <span class="absolute top-6 left-6 text-[10px] font-black uppercase bg-surface-container px-2 py-1 rounded">{{ $relatedLaptop['badge_label'] }}</span>
                            <h4 class="text-lg font-black tracking-tight mb-1">{{ $relatedLaptop['name'] }}</h4>
                            <p class="text-sm text-on-surface-variant font-medium">{{ $relatedLaptop['price'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
