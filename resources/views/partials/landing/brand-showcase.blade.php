@if ($brands->isNotEmpty())
    <section class="max-w-[1600px] mx-auto px-4 sm:px-8 pb-20 sm:pb-24">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 sm:gap-6 mb-8 sm:mb-10">
            <div class="max-w-2xl">
                <span class="text-[11px] sm:text-xs font-black uppercase tracking-[0.24em] sm:tracking-[0.3em] text-primary mb-3 sm:mb-4 block">Brand Directory</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black tracking-tighter text-on-surface mb-3 sm:mb-4">Explore by brand.</h2>
                <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                    Beberapa brand aktif dari database kami, siap dipakai untuk mulai menjelajahi katalog berdasarkan ekosistem yang Anda cari.
                </p>
            </div>
            <a class="inline-flex w-full sm:w-fit items-center justify-between sm:justify-start gap-2 text-xs font-bold uppercase tracking-widest text-primary border border-primary/20 sm:border-b sm:border-primary sm:border-t-0 sm:border-x-0 rounded-full sm:rounded-none px-4 py-3 sm:px-0 sm:py-0 sm:pb-1 hover:text-primary-container hover:border-primary-container transition-colors" href="{{ route('brands.index') }}">
                <span>View All Brands</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-8">
            @foreach ($brands->take(4) as $brand)
                <article class="group bg-surface-container-lowest rounded-[1.75rem] sm:rounded-[2rem] p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-[0_20_40px_rgba(19,27,46,0.06)] hover:-translate-y-1">
                    <div class="relative h-40 sm:h-56 w-full bg-surface-container-low rounded-[1.35rem] sm:rounded-[1.5rem] overflow-hidden mb-4 sm:mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(37,99,235,0.14),_transparent_55%)]"></div>
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">
                            Brand
                        </div>
                        <span class="text-6xl sm:text-7xl font-black tracking-tighter text-on-surface/80">{{ $brand['accent'] }}</span>
                    </div>
                    <div class="px-1 sm:px-2 pb-1 sm:pb-2 flex flex-col flex-1">
                        <div class="mb-3 sm:mb-4">
                            <span class="text-[10px] font-bold text-tertiary uppercase tracking-widest mb-1 block">Manufacturer</span>
                            <h3 class="font-bold text-lg sm:text-xl leading-tight text-on-surface">{{ $brand['name'] }}</h3>
                            <p class="text-primary font-black text-base sm:text-lg mt-1">
                                {{ $brand['catalog_count'] }} {{ \Illuminate\Support\Str::plural('Laptop', $brand['catalog_count']) }}
                            </p>
                        </div>
                        <p class="text-on-surface-variant text-sm leading-relaxed mb-5 sm:mb-6">
                            Jelajahi koleksi {{ $brand['name'] }} yang tersedia dan temukan model yang paling sesuai dengan kebutuhan workflow Anda.
                        </p>
                        <a class="w-full mt-auto py-3 bg-surface-container-high group-hover:bg-primary group-hover:text-on-primary text-on-surface text-sm font-bold rounded-full transition-all flex items-center justify-center gap-2" href="{{ $brand['catalog_url'] }}">
                            <span>View Catalog</span>
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
