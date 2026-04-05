<aside class="hidden md:block md:col-span-3 lg:col-span-2" id="filters">
    <form action="{{ $filtersAction ?? url('/') }}" id="filters-form" method="GET">
        <div class="sticky top-32 flex flex-col gap-4 p-6 bg-slate-100 dark:bg-slate-900 rounded-[2rem]">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Filters</h2>
                <p class="text-xs font-light text-slate-500">Refine by Specification</p>
            </div>
            <nav class="space-y-2">
                <label class="block cursor-pointer" data-all-category-option>
                    <input class="sr-only" name="all_categories" type="checkbox" value="1" @checked($allCategoriesSelected)/>
                    @if ($allCategoriesSelected)
                        <span class="w-full flex items-center gap-3 p-3 bg-blue-600 text-white rounded-full font-['Inter'] text-sm font-medium transition-all duration-200" data-category-pill>
                            <span class="material-symbols-outlined" data-icon="apps">apps</span>
                            <span>All</span>
                        </span>
                    @else
                        <span class="w-full flex items-center gap-3 p-3 text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-full font-['Inter'] text-sm font-medium transition-all duration-200" data-category-pill>
                            <span class="material-symbols-outlined" data-icon="apps">apps</span>
                            <span>All</span>
                        </span>
                    @endif
                </label>
                @forelse ($categories as $category)
                    <label class="block cursor-pointer" data-category-option>
                        <input class="sr-only" name="categories[]" type="checkbox" value="{{ $category['slug'] }}" @checked(in_array($category['slug'], $selectedCategories ?? [], true))/>
                        @if (in_array($category['slug'], $selectedCategories ?? [], true))
                            <span class="w-full flex items-center gap-3 p-3 bg-blue-600 text-white rounded-full font-['Inter'] text-sm font-medium transition-all duration-200" data-category-pill>
                                <span class="material-symbols-outlined" data-icon="{{ $category['icon'] }}">{{ $category['icon'] }}</span>
                                <span>{{ $category['name'] }}</span>
                            </span>
                        @else
                            <span class="w-full flex items-center gap-3 p-3 text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-full font-['Inter'] text-sm font-medium transition-all duration-200" data-category-pill>
                                <span class="material-symbols-outlined" data-icon="{{ $category['icon'] }}">{{ $category['icon'] }}</span>
                                <span>{{ $category['name'] }}</span>
                            </span>
                        @endif
                    </label>
                @empty
                    <button class="w-full flex items-center gap-3 p-3 bg-blue-600 text-white rounded-full font-['Inter'] text-sm font-medium transition-all duration-200" type="button">
                        <span class="material-symbols-outlined" data-icon="laptop_mac">laptop_mac</span>
                        <span>No Category</span>
                    </button>
                @endforelse
            </nav>
            <div class="mt-8 space-y-6">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-4">Price Range</span>
                    <input class="w-full accent-primary" id="max-price-range" max="{{ $priceRange['max'] }}" min="{{ $priceRange['min'] }}" name="max_price" type="range" value="{{ $priceRange['selected'] }}"/>
                    <div class="flex justify-between mt-2 text-xs text-on-surface-variant">
                        <span>Rp {{ number_format($priceRange['min'], 0, ',', '.') }}</span>
                        <span id="max-price-display">Rp {{ number_format($priceRange['selected'], 0, ',', '.') }}</span>
                    </div>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-4">Brand</span>
                    <div class="space-y-3">
                        @forelse ($brands as $brand)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input class="rounded-sm border-outline-variant text-primary focus:ring-primary/20" name="brands[]" type="checkbox" value="{{ $brand['slug'] }}" @checked(in_array($brand['slug'], $selectedBrands, true))/>
                                <span class="text-sm text-on-surface group-hover:text-primary transition-colors">{{ $brand['name'] }}</span>
                            </label>
                        @empty
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input class="rounded-sm border-outline-variant text-primary focus:ring-primary/20" type="checkbox"/>
                                <span class="text-sm text-on-surface group-hover:text-primary transition-colors">No Brand</span>
                            </label>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="mt-8 flex flex-col gap-2">
                <button class="py-3 w-full bg-on-surface text-background rounded-full font-bold text-xs uppercase tracking-widest hover:bg-primary transition-colors">
                    Apply Filters
                </button>
                <a class="py-3 w-full text-center bg-slate-300 text-slate-900 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-slate-400 transition-colors" href="{{ $filtersResetUrl ?? url('/') }}">
                    Reset
                </a>
            </div>
        </div>
    </form>
</aside>
