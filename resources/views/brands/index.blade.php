@extends('layouts.catalog', [
    'title' => 'Brand Laptop | E-Catalog Laptop',
    'navItems' => [
        ['label' => 'Home', 'href' => route('home'), 'matchRoutes' => ['home']],
        ['label' => 'Catalog', 'href' => route('catalog.index'), 'matchRoutes' => ['catalog.index', 'laptops.show']],
        ['label' => 'Brand', 'href' => route('brands.index'), 'matchRoutes' => ['brands.index']],
        ['label' => 'Category', 'href' => route('categories.index'), 'matchRoutes' => ['categories.index']],
    ],
    'mobileNavItems' => [
        ['label' => 'Catalog', 'icon' => 'laptop_mac', 'href' => route('catalog.index')],
        ['label' => 'Search', 'icon' => 'search', 'href' => route('brands.index'), 'active' => true],
        ['label' => 'Saved', 'icon' => 'bookmark', 'href' => route('brands.index')],
        ['label' => 'Cart', 'icon' => 'shopping_cart', 'href' => route('catalog.index'), 'hasIndicator' => true],
    ],
])

@section('content')
    <main class="pt-20 lg:pt-8 pb-24">
        <section class="mb-20 max-w-[1600px] mx-auto px-8">
            <div class="max-w-4xl">
                <span class="text-tertiary font-bold tracking-widest text-[0.75rem] uppercase mb-4 block">MANUFACTURER DIRECTORY</span>
                <h1 class="text-[3.5rem] font-black leading-[1.1] tracking-tighter text-on-background mb-6">
                    Explore by Brand
                </h1>
                <p class="text-on-surface-variant text-lg max-w-2xl leading-relaxed">
                    Discover the engineering philosophies behind the world's most powerful computing machines. From creative precision to raw gaming dominance.
                </p>
            </div>
        </section>

        <div class="max-w-[1600px] mx-auto px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($brands as $brand)
                <div class="group bg-surface-container-lowest rounded-[2rem] p-4 flex flex-col transition-all duration-300 hover:shadow-[0_20_40px_rgba(19,27,46,0.06)] hover:-translate-y-1">
                    <div class="relative h-64 w-full bg-surface-container-low rounded-[1.5rem] overflow-hidden mb-6 flex items-center justify-center">
                        @if (!empty($brand['logo']))
                            <img alt="{{ $brand['name'] }} Logo" class="w-28 h-28 object-contain grayscale group-hover:grayscale-0 transition-all duration-500" data-alt="{{ $brand['name'] }} Logo" src="{{ $brand['logo'] }}"/>
                        @else
                            <span class="text-6xl font-black text-on-surface/70">{{ $brand['accent'] }}</span>
                        @endif
                        <div class="absolute top-4 left-4 bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">
                            Brand
                        </div>
                    </div>
                    <div class="px-2 pb-2 flex flex-col flex-1">
                        <div class="mb-2">
                            <h3 class="font-bold text-lg leading-tight">{{ $brand['name'] }}</h3>
                            @if ($brand['catalog_count'] !== null)
                                <span class="text-primary font-black text-lg">{{ $brand['catalog_count'] }} Produk</span>
                            @else
                                <span class="text-primary font-black text-lg">Curated Brand</span>
                            @endif
                        </div>
                        <p class="text-on-surface-variant text-sm leading-relaxed mb-6">{{ $brand['description'] }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($brand['tags'] as $tag)
                                <span class="text-[10px] bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <a class="w-full mt-6 py-3 bg-surface-container-high group-hover:bg-primary group-hover:text-on-primary text-on-surface font-bold rounded-full transition-all flex items-center justify-center gap-2" href="{{ $brand['catalog_url'] }}">
                            <span>View Catalog</span>
                            <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
@endsection
