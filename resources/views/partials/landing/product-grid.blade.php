<section class="md:col-span-9 lg:col-span-10">
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Curated Selection</h2>
            <p class="text-on-surface-variant">{{ $laptops->total() }} High-Performance Models Available</p>
        </div>
        <div class="flex gap-2">
            <button class="p-2 rounded-lg bg-surface-container-high text-primary">
                <span class="material-symbols-outlined">grid_view</span>
            </button>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($laptops as $laptop)
            <div
                class="group bg-surface-container-lowest rounded-[2rem] p-4 flex flex-col transition-all duration-300 hover:shadow-[0_20_40px_rgba(19,27,46,0.06)] hover:-translate-y-1">
                <div class="relative h-64 w-full bg-surface-container-low rounded-[1.5rem] overflow-hidden mb-6">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        data-alt="{{ $laptop['alt'] }}" src="{{ $laptop['image'] }}" />
                    <div
                        class="absolute top-4 left-4 bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">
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
                            <span
                                class="text-[10px] bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">{{ $badge }}</span>
                        @endforeach
                    </div>
                    <a class="w-full py-3 bg-surface-container-high group-hover:bg-primary group-hover:text-on-primary text-on-surface font-bold rounded-full transition-all flex items-center justify-center gap-2"
                        href="{{ $laptop['detail_url'] }}">
                        <span>Detail Specifications</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-[2rem] bg-surface-container-lowest p-10 text-center text-on-surface">
                <h3 class="text-xl font-bold">Belum ada data laptop aktif</h3>
                <p class="mt-3 text-on-surface-variant">Tambahkan data laptop di panel admin agar curated selection terisi
                    otomatis.</p>
            </div>
        @endforelse
    </div>
    @if ($laptops->hasPages())
        <div class="mt-10 flex items-center justify-center gap-2">
            @if ($laptops->onFirstPage())
                <span
                    class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface-variant font-bold text-sm">Prev</span>
            @else
                <a class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface font-bold text-sm hover:bg-surface-container-highest transition-colors"
                    href="{{ $laptops->previousPageUrl() }}">Prev</a>
            @endif

            @foreach ($laptops->getUrlRange(1, $laptops->lastPage()) as $page => $url)
                @if ($page === $laptops->currentPage())
                    <span class="px-4 py-2 rounded-full bg-primary text-on-primary font-bold text-sm">{{ $page }}</span>
                @else
                    <a class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface font-bold text-sm hover:bg-surface-container-highest transition-colors"
                        href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($laptops->hasMorePages())
                <a class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface font-bold text-sm hover:bg-surface-container-highest transition-colors"
                    href="{{ $laptops->nextPageUrl() }}">Next</a>
            @else
                <span
                    class="px-4 py-2 rounded-full bg-surface-container-high text-on-surface-variant font-bold text-sm">Next</span>
            @endif
        </div>
    @endif
</section>