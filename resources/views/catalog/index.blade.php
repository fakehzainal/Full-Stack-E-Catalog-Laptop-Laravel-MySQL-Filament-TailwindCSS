@extends('layouts.catalog', [
    'title' => 'Catalog Laptop | E-Catalog Laptop',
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
    <main class="pt-14 lg:pt-8 pb-24 bg-surface">
        <div class="max-w-[1600px] mx-auto px-8 grid grid-cols-1 md:grid-cols-12 gap-12">
            @include('partials.landing.filters', [
                'filtersAction' => route('catalog.index'),
                'filtersResetUrl' => route('catalog.index'),
            ])

            <section class="md:col-span-9 lg:col-span-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse ($laptops as $laptop)
                    <div class="group bg-surface-container-lowest rounded-[2rem] p-4 flex flex-col transition-all duration-300 hover:shadow-[0_20_40px_rgba(19,27,46,0.06)] hover:-translate-y-1">
                        <div class="relative h-64 w-full bg-surface-container-low rounded-[1.5rem] overflow-hidden mb-6">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="{{ $laptop['alt'] }}" src="{{ $laptop['image'] }}"/>
                            <div class="absolute top-4 left-4 bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">
                                {{ $laptop['badge_label'] }}
                            </div>
                        </div>
                        <div class="px-2 pb-2">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="font-bold text-lg leading-tight">{{ $laptop['name'] }}</h3>
                                    <span class="text-primary font-black text-lg">{{ $laptop['price'] }}</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach (array_slice($laptop['badges'], 0, 3) as $badge)
                                    <span class="text-[10px] bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">{{ $badge }}</span>
                                @endforeach
                            </div>
                            <a class="w-full py-3 bg-surface-container-high group-hover:bg-primary group-hover:text-on-primary text-on-surface font-bold rounded-full transition-all flex items-center justify-center gap-2" href="{{ $laptop['detail_url'] }}">
                                <span>Detail Specifications</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-xl bg-surface-container-lowest p-10 text-center text-on-surface">
                        <h3 class="text-xl font-bold">Belum ada data laptop aktif</h3>
                        <p class="mt-3 text-on-surface-variant">Tambahkan data laptop di panel admin agar katalog terisi otomatis.</p>
                    </div>
                @endforelse
            </div>
            @if ($laptops->hasPages())
                <div class="mt-20 flex justify-center items-center gap-4">
                    @if ($laptops->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-200 text-on-surface-variant">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </span>
                    @else
                        <a class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-200 text-on-surface-variant hover:bg-primary hover:text-on-primary transition-all" href="{{ $laptops->previousPageUrl() }}">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </a>
                    @endif
                    <div class="flex gap-2">
                        @foreach ($laptops->getUrlRange(1, $laptops->lastPage()) as $page => $url)
                            @if ($page === $laptops->currentPage())
                                <span class="w-10 h-10 flex items-center justify-center rounded-full bg-primary text-on-primary font-bold">{{ $page }}</span>
                            @else
                                <a class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-on-surface hover:bg-slate-100 transition-all font-bold" href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>
                    @if ($laptops->hasMorePages())
                        <a class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-on-surface hover:bg-primary hover:text-on-primary transition-all" href="{{ $laptops->nextPageUrl() }}">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </a>
                    @else
                        <span class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-on-surface">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </span>
                    @endif
                </div>
            @endif
            </section>
        </div>
    </main>
@endsection

@push('scripts')
    @include('partials.landing.filters-script')
@endpush
