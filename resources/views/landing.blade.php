@extends('layouts.catalog', [
    'title' => 'E-Catalog Laptop | Laptop Catalog',
    'navItems' => [
        ['label' => 'Home', 'href' => route('home'), 'matchRoutes' => ['home']],
        ['label' => 'Catalog', 'href' => route('catalog.index'), 'matchRoutes' => ['catalog.index']],
        ['label' => 'Brand', 'href' => route('brands.index'), 'matchRoutes' => ['brands.index']],
        ['label' => 'Category', 'href' => route('categories.index'), 'matchRoutes' => ['categories.index']],
    ],
    'mobileNavItems' => [
        ['label' => 'Catalog', 'icon' => 'laptop_mac', 'href' => route('catalog.index')],
        ['label' => 'Search', 'icon' => 'search', 'href' => route('catalog.index')],
        ['label' => 'Saved', 'icon' => 'bookmark', 'href' => route('catalog.index')],
        ['label' => 'Cart', 'icon' => 'shopping_cart', 'href' => route('catalog.index'), 'hasIndicator' => true],
    ],
])

@section('hero')
    @include('partials.landing.hero')
@endsection

@section('content')
    <div class="max-w-[1600px] mx-auto px-8 mb-16 sm:mb-20 grid grid-cols-1 md:grid-cols-12 gap-12" id="catalog">
        @include('partials.landing.filters')
        @include('partials.landing.product-grid')
    </div>

    @include('partials.landing.brand-showcase')
@endsection

@push('scripts')
    @include('partials.landing.filters-script')
@endpush
