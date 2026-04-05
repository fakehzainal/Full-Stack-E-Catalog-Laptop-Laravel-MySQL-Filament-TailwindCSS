<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Kategori;
use App\Models\Laptop;
use App\Models\Merk;
use Barryvdh\DomPDF\Facade\Pdf;

$fallbackLaptopImage = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBJq97y39vSDqjQU59KgFft4A15uABy0QSBVmWD1pDG0fTxcsEKswzBeYnPLAC09pk57HQtYWWNWttVP7UVITJ8fWtsY_ZLpvBbovP80ge6RheTI92vxniyPWpWilRnMMc3C8AvokjWE7F5kGckyrAZ27CqscY9QpNUTAQp99PMh5UtXpUDvJdqgq2Kw6kh57rpqROPGtv7Y2OzTDC0Q5yADPjJN_0FP-iE6B02bXqIO7XsvaJRIIMLUSt2aWHXs6Mr97cg9l0YGb0';
$resolveLaptopImage = fn (?string $image) => $image
    ? Storage::disk('public')->url($image)
    : $fallbackLaptopImage;
$formatLaptopCard = function (Laptop $laptop, bool $hasCategoriesTable, bool $hasBrandsTable) use ($resolveLaptopImage) {
    return [
        'name' => $laptop->name,
        'slug' => $laptop->slug,
        'detail_url' => $laptop->slug ? route('laptops.show', $laptop->slug) : '#',
        'price' => 'Rp ' . number_format((float) $laptop->price, 0, ',', '.'),
        'image' => $resolveLaptopImage($laptop->image),
        'alt' => $laptop->name,
        'badges' => array_values(array_filter([
            $laptop->processor,
            $laptop->ram ? $laptop->ram . 'GB RAM' : null,
            $laptop->display,
            $laptop->graphics,
            $laptop->storage,
        ])),
        'badge_label' => ($hasCategoriesTable ? $laptop->kategori?->name : null) ?? ($hasBrandsTable ? $laptop->merk?->name : null) ?? 'Featured',
    ];
};
$buildCatalogData = function (int $perPage = 9) use ($formatLaptopCard) {
    $laptops = new LengthAwarePaginator([], 0, $perPage, 1, [
        'path' => request()->url(),
        'query' => request()->query(),
    ]);
    $categories = collect();
    $brands = collect();
    $hasLaptopsTable = Schema::hasTable('laptops');
    $hasCategoriesTable = Schema::hasTable('kategoris');
    $hasBrandsTable = Schema::hasTable('merks');
    $selectedCategories = collect(request()->input('categories', []))
        ->filter()
        ->values()
        ->all();
    $allCategoriesSelected = request()->boolean('all_categories') || empty($selectedCategories);
    $selectedBrands = collect(request()->input('brands', []))
        ->filter()
        ->values()
        ->all();
    $searchQuery = trim((string) request('q', ''));
    $selectedMaxPrice = request('max_price');
    $priceRange = [
        'min' => 0,
        'max' => 50000000,
        'selected' => 50000000,
    ];

    if ($hasLaptopsTable) {
        $maxPrice = (int) Laptop::query()
            ->where('is_active', true)
            ->max('price');

        if ($maxPrice > 0) {
            $priceRange['max'] = $maxPrice;
            $priceRange['selected'] = $selectedMaxPrice !== null
                ? max($priceRange['min'], min((int) $selectedMaxPrice, $maxPrice))
                : $maxPrice;
        }

        $laptopQuery = Laptop::query()
            ->when($hasBrandsTable, fn ($query) => $query->with('merk'))
            ->when($hasCategoriesTable, fn ($query) => $query->with('kategori'))
            ->where('is_active', true)
            ->when($hasCategoriesTable && ! $allCategoriesSelected && $selectedCategories, function ($query) use ($selectedCategories) {
                $query->whereHas('kategori', function ($kategoriQuery) use ($selectedCategories) {
                    $kategoriQuery->whereIn('slug', $selectedCategories);
                });
            })
            ->when($hasBrandsTable && $selectedBrands, function ($query) use ($selectedBrands) {
                $query->whereHas('merk', function ($merkQuery) use ($selectedBrands) {
                    $merkQuery->whereIn('slug', $selectedBrands);
                });
            })
            ->when($searchQuery !== '', function ($query) use ($searchQuery, $hasBrandsTable, $hasCategoriesTable) {
                $query->where(function ($searchBuilder) use ($searchQuery, $hasBrandsTable, $hasCategoriesTable) {
                    $searchBuilder
                        ->where('name', 'like', '%' . $searchQuery . '%')
                        ->orWhere('processor', 'like', '%' . $searchQuery . '%')
                        ->orWhere('storage', 'like', '%' . $searchQuery . '%')
                        ->orWhere('display', 'like', '%' . $searchQuery . '%')
                        ->orWhere('graphics', 'like', '%' . $searchQuery . '%')
                        ->orWhere('description', 'like', '%' . $searchQuery . '%');

                    if ($hasBrandsTable) {
                        $searchBuilder->orWhereHas('merk', function ($merkQuery) use ($searchQuery) {
                            $merkQuery->where('name', 'like', '%' . $searchQuery . '%');
                        });
                    }

                    if ($hasCategoriesTable) {
                        $searchBuilder->orWhereHas('kategori', function ($kategoriQuery) use ($searchQuery) {
                            $kategoriQuery->where('name', 'like', '%' . $searchQuery . '%');
                        });
                    }
                });
            })
            ->when($selectedMaxPrice !== null, function ($query) use (&$priceRange) {
                $query->where('price', '<=', $priceRange['selected']);
            })
            ->latest();

        $laptops = $laptopQuery
            ->paginate($perPage)
            ->withQueryString();

        $laptops->getCollection()->transform(
            fn (Laptop $laptop) => $formatLaptopCard($laptop, $hasCategoriesTable, $hasBrandsTable)
        );
    }

    if ($hasCategoriesTable) {
        $categories = Kategori::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Kategori $kategori) {
                $icon = match (strtolower($kategori->name)) {
                    'gaming' => 'sports_esports',
                    'office' => 'work',
                    'creator' => 'brush',
                    'student' => 'school',
                    default => 'laptop_mac',
                };

                return [
                    'name' => $kategori->name,
                    'icon' => $icon,
                    'slug' => $kategori->slug,
                ];
            });
    }

    if ($hasBrandsTable) {
        $brands = Merk::query()
            ->withCount(['laptop' => fn ($query) => $query->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Merk $merk) => [
                'name' => $merk->name,
                'slug' => $merk->slug,
                'accent' => strtoupper(substr($merk->name, 0, 1)),
                'catalog_count' => $merk->laptop_count,
                'catalog_url' => route('catalog.index', ['brands' => [$merk->slug]]),
            ]);
    }

    return [
        'laptops' => $laptops,
        'categories' => $categories,
        'brands' => $brands,
        'selectedCategories' => $selectedCategories,
        'allCategoriesSelected' => $allCategoriesSelected,
        'selectedBrands' => $selectedBrands,
        'searchQuery' => $searchQuery,
        'priceRange' => $priceRange,
    ];
};

Route::get('/', function () use ($buildCatalogData) {
    return view('landing', $buildCatalogData(6));
})->name('home');

Route::get('/catalog', function () use ($buildCatalogData) {
    return view('catalog.index', $buildCatalogData(9));
})->name('catalog.index');

Route::get('/merk', function () {
    $brandProfiles = [
        'apple' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDNkQwbcoAtsJVOe4hr_Xq8flmrjffMPeoAman-b6AeqfoCLLG5SZCmN1u-AO8qLKFzWrCKrLFYsr87UOqtD93iJoDATAlKpVc_J14NYKV9mHpTn_T0ODzbg73pERwmQ3tcYzs7xi8xbY_TZP9L9MhduG54-MIzOjAB0YvinWr3H5_gW3ehf5jxoKh3NBFmA32vpLWnaA1CY9TzBm7Ju56SXxOBT18kxKyg1kPvhK6lA8wEtZdK54Tq57hw_yyWb-5HF8_UqDj7ZXE',
            'description' => 'Precision & Design. Leading the industry with seamless integration and high-performance silicon chips.',
            'tags' => ['M3 MAX', 'RETINA'],
            'accent' => 'A',
        ],
        'asus' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD0rpKs_lbGdjhXodHkOXKy6YxJioJBSqxHiWNm40ek0qZH2r9HOScgqS8itsveTDCLKhzJfWxkHx-8kM8KNgVP7mYzZbpS64B0SvO1f-KT7-2vDEI8FnY6gfNGHhXb5JTnYRN77FhBIn0l3wiEbeWnWFafX6UUjTUyXlAnWhD1IFQOMpA92oGmWq8jZQKJDg2rcU2oLQWLnaAtu5jUE7uhxHr-SIbhz7FRKw2I62JxdCF2zkZhym0cMQ4MesAEo5hk5_bwtLMjoMA',
            'description' => 'Gaming Performance. ROG and TUF ecosystems pushing the boundaries of frame rates and cooling thermal tech.',
            'tags' => ['ROG', 'OLED'],
            'accent' => 'S',
        ],
        'lenovo' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA6bliyztXpQ_ynio6y6QF3pPaDHFqms8AHQxtk3Nw0W8THUBiED-Vm6Hz0OF9L3kH7SvTXwhjR0qsiNh3kaGR_aPNsPfah9vMiV_zbEAWC4Ue7M9AL2OdMN7_e08Z_bVehPeoOWQ3s15xBuNrTg4ANa8xD4kDq3hCZBJy7pcqYWzJOAGXpkW0oH4jztNK_IsW7AkU3nFLnsP_P3l5BpBKb-vcoQmc32HANA8LxjHFHfZFJSwJVGE5btbRe5dtFuVPjIwsR9NW1CqI',
            'description' => 'Productivity & Durability. The iconic ThinkPad heritage meets modern Yoga flexibility for enterprise excellence.',
            'tags' => ['THINKPAD', 'YOGA'],
            'accent' => 'L',
        ],
        'dell' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDXJ4L0-oprJ5arkPacTb9jbazoRXsk58Y3fH1mychNPWRkv6QXKVEl9klTfKdlY6ARNOqCpm9Ri-KSKim8p_Lu3hIlitPih1J-5uA0b9kQCC1MN0k-vJBPeUolQ5aFjjuWL5zYE7cqbBxhre19irqYqz_BHHFqtmO_ApdoggUxNnac4OBaY39Wz4Z_95wK9MN-XLQDtDRfUifJvSv6ljSGjAsneTOL-UswOwDzZY38uCqiR9fgcEJZjmgEEKRAhF3MtI2muLwsMRo',
            'description' => 'Workstation Power. XPS series setting the standard for thin-and-light power with infinity-edge displays.',
            'tags' => ['XPS', 'PRECISION'],
            'accent' => 'D',
        ],
        'hp' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDLMXJ451m2arscmaxiZ-zACyZSJaKtR1ws6z65ydbZDU4GzTsITbo8J3i5jGOJQLyMUnhp6yk5PWwAmiatYcHIIJ_4IMbdNM-l_aiYoIrYp6mWjefN9mzXzumUJ-eCZyNyovTRBzwj3d8qWo8OmBDgdbTOZofbJ8emR9Adk86Ne2TaY7DglwpohB1EiwiV4xk7F09aKzXtjrtb7b6qyFK3t0SMOwTa4HmJQVf6PAagCnmxuvwK1qATg-o1ek1ehHLaAZKNSpTuNOA',
            'description' => 'Versatile Engineering. From premium Spectre designs to the gaming-focused OMEN performance towers.',
            'tags' => ['SPECTRE', 'OMEN'],
            'accent' => 'H',
        ],
        'razer' => [
            'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC6mLq19hoVinmBlNuW7t3pTc32mtA9Qd_wSp4DnAHYevFJMjgKGvpfpGR5Zyb2MiwpgBD8noMe-SL4atYfuh43l_Tr4NdVf_6q2s5L0WzAjoSNvSiKZmxVtOcj0ZTE8miVfbi6f12V-N5wfFXTxwZ8ybNkDTadSmi5jHEczqbJ9lFj3Shek2FL2uHbKsPExnz3pdMNrxDGN8VlgN5gJWzlCVyenJj8n5ABcb3oUjvId51oUSpT4EcOXG0vj03uRT77pdzNOPNA0Qg',
            'description' => 'Ultra-Premium Gaming. CNC-milled aluminum chassis paired with the world\'s fastest mobile displays.',
            'tags' => ['BLADE', 'CHROMA'],
            'accent' => 'R',
        ],
    ];

    $brands = collect();

    if (Schema::hasTable('merks')) {
        $brands = Merk::query()
            ->withCount(['laptop' => fn ($query) => $query->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Merk $merk) use ($brandProfiles) {
                $profile = $brandProfiles[$merk->slug] ?? [];

                return [
                    'name' => $merk->name,
                    'slug' => $merk->slug,
                    'logo' => $profile['logo'] ?? null,
                    'description' => $merk->description ?: ($profile['description'] ?? 'Brand ini menghadirkan lini laptop dengan karakter desain dan performa yang khas untuk kebutuhan profesional maupun enthusiast.'),
                    'tags' => $profile['tags'] ?? [strtoupper($merk->name)],
                    'accent' => $profile['accent'] ?? strtoupper(substr($merk->name, 0, 1)),
                    'catalog_url' => route('catalog.index', ['brands' => [$merk->slug]]),
                    'catalog_count' => $merk->laptop_count,
                ];
            });
    }

    if ($brands->isEmpty()) {
        $brands = collect($brandProfiles)->map(function (array $profile, string $slug) {
            $name = ucfirst($slug);

            return [
                'name' => $name,
                'slug' => $slug,
                'logo' => $profile['logo'],
                'description' => $profile['description'],
                'tags' => $profile['tags'],
                'accent' => $profile['accent'],
                'catalog_url' => route('catalog.index'),
                'catalog_count' => null,
            ];
        })->values();
    }

    return view('brands.index', [
        'brands' => $brands,
    ]);
})->name('brands.index');

Route::get('/category', function () use ($fallbackLaptopImage) {
    $categoryProfiles = [
        'gaming' => [
            'label' => 'PERFORMANCE',
            'title' => 'Gaming',
            'description' => 'Raw computational power and thermal excellence for elite competitors and enthusiasts.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDHG8CDJLs9ibTosCqs_DfBDqI1M31EnVj-W-aSjiEtzDk-umWEgiJ2PRivNumrxfIG1Ph0kH7K6-dOcQlCEXQOoEK0guwwojmgC38qtr5jV2nsEngtJmYtVUgpcPbvNArYwmKTsdIny1qtjVJTf8vuFXe28WSvJ08rAOFeErnqqDzkQ0uBn_VcvR9XZ7Pci_VFP-NRexOahIxK4UmWDQP53TFFJ4ifeYljFiT2S6gPta3WTs3cezo7U6CBtBdZPm922TDkbeVJ2dI',
        ],
        'office' => [
            'label' => 'RELIABILITY',
            'title' => 'Professional Workstation',
            'description' => 'ISV-certified hardware for engineers, data scientists, and heavy computational tasks.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAov2XVQ1e4M619mDMByo3UQyIjKThcOGgn6HsEDYGxVEUX5zJAFeea_dAB7-kExrEu-aBK5DFJ4FTxGSHbS6L6QOUUJoNS92wqJ4IZwI-_iWdoxcaDwx_2FWkr6N70vBvLATQBQagW9Z3WEQS11zj0hpNEXdi0Wqb1WsTtZpvwMhTeSHpGF6nstq7r2yFcsVuEoybA2x8B_Vkm-mqO7BmiyWRruCciGVSwBPIBqaJb2oGqQAyqol3jcUZVs5ucYS5UlYEeJBTxAPA',
        ],
        'student' => [
            'label' => 'VERSATILITY',
            'title' => 'Student & Education',
            'description' => 'Balanced efficiency and durability designed to withstand the rigorous demands of the academic journey.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlEuOtFu-xucEJ_ltsulVZjjldyEM9zJgBMawB8e0qt_vqpRmh1BMoZ9AQq2gW41qVFsa7hVMufBd7FESUKg2AqUeXM2S6GrACVQ0iqwCKSkglUkuCV2lWpvk5oRoh-EhTum3IFNiAgOO08sLdDgrZhcyiK5eL6dH78hDIwYyBU1fdWOpQFCJkzDWGGy5vjfSZ73j1pFbTMF5578Mr-Qz1ISMa2_ZFoEuZoQn7XrxAOwsq1KDnWQQdWxbxMEOTHjD0odu00bshD18',
        ],
        'ultra-portable' => [
            'label' => 'MOBILITY',
            'title' => 'Ultra-Portable',
            'description' => 'Featherweight engineering without compromising the executive experience or battery life.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYuqY2_NCG8SUue6hJZLy50XvO9lB8CoB1599Uy_0O5zaTcscyBOErYZfb_YR6ocWGxlMAbrt3_uuKAIhatP6yHRCLWkVJeXwyCT_w_jLU0847w7OBKGVLkqy6_kmomlK-WgKu4Uomn-wRJkyhq0gBri75IohQVtDdlHzkmhfUi9G1ewG3KKrf8cs7RHtiute6ed8j2y50apMy7Z3WjndjYsEqdUsrsNbCYYr4EaXU7oojUxq0r_hS6zr_ZSJuxSetHlR4N50O074',
        ],
        'creative' => [
            'label' => 'PRECISION',
            'title' => 'Creative Studio',
            'description' => 'Color-accurate displays and rapid rendering for visual storytellers and designers.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCDvdGD7aGTMfoZkzXpPUHjUmzM3LhsTeKd07Gexho-uBwQjUEYdDQVWA0eokSYVxy_zjbHCV4K3I5J79hiuKO48GoLnoJUX-epf9K8XntBhhhs4JrWm2JVCm1EjAXEpV1oRk3vPZuWFlDGt1c_CzcBus_6bywzHXtZz1zxvMDsu2_XTFM1JSJ6q8a1HjP9ba10z6eZ_ddyFZvxTahjB0LFjOscQHp46kpnUdswbHJyNo59BL_zYGlqt_Y9S9so04sYXNv0Yp_NWaE',
        ],
        'enterprise' => [
            'label' => 'SECURITY',
            'title' => 'Enterprise',
            'description' => 'Fortified security and fleet management for modern corporate ecosystems.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDVpjfhC-zRpwoyzI-Ps9wlJJW07j1QBb2PQZ0t9SUo2AYZXKhPlrKap2lXVvzsk9SfDwoL4VGtQHYYH2k3l-7MNgMDH6CW0ifg83XgBQzZz5Fim2UEkVVR3-hE9pCbCz0HCKtlnOVqVND28xbJAhqlf7RAFGqrEH_zVmR8YuylhAADbnJi74lpxtrAfcndv74ejhQlQbKxW8pP8TwB5CM3wvkUuNSL_Wc-4F-x2uXqMAonOaI1nfq4ziQ3Yhrv4O976lk82w6Ze8s',
        ],
    ];

    $categories = collect();

    if (Schema::hasTable('kategoris')) {
        $categories = Kategori::query()
            ->withCount(['laptop' => fn ($query) => $query->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Kategori $kategori) use ($categoryProfiles, $fallbackLaptopImage) {
                $profile = $categoryProfiles[$kategori->slug] ?? [];

                return [
                    'name' => $kategori->name,
                    'slug' => $kategori->slug,
                    'label' => $profile['label'] ?? 'CATEGORY',
                    'title' => $profile['title'] ?? $kategori->name,
                    'description' => $kategori->description ?: ($profile['description'] ?? 'Kategori ini menghadirkan pilihan laptop yang sudah dikurasi sesuai pola kerja dan performa yang dibutuhkan.'),
                    'image' => $profile['image'] ?? $fallbackLaptopImage,
                    'catalog_url' => route('catalog.index', ['categories' => [$kategori->slug]]),
                    'count' => $kategori->laptop_count,
                ];
            });
    }

    if ($categories->isEmpty()) {
        $categories = collect($categoryProfiles)->map(function (array $profile, string $slug) {
            return [
                'name' => ucwords(str_replace('-', ' ', $slug)),
                'slug' => $slug,
                'label' => $profile['label'],
                'title' => $profile['title'],
                'description' => $profile['description'],
                'image' => $profile['image'],
                'catalog_url' => route('catalog.index'),
                'count' => null,
            ];
        })->values();
    }

    return view('categories.index', [
        'categories' => $categories,
    ]);
})->name('categories.index');

Route::get('/laptops/{slug}', function (string $slug) use ($resolveLaptopImage, $formatLaptopCard, $fallbackLaptopImage) {
    abort_unless(Schema::hasTable('laptops'), 404);

    $hasCategoriesTable = Schema::hasTable('kategoris');
    $hasBrandsTable = Schema::hasTable('merks');

    $laptop = Laptop::query()
        ->when($hasBrandsTable, fn ($query) => $query->with('merk'))
        ->when($hasCategoriesTable, fn ($query) => $query->with('kategori'))
        ->where('is_active', true)
        ->where('slug', $slug)
        ->firstOrFail();

    $relatedLaptops = Laptop::query()
        ->when($hasBrandsTable, fn ($query) => $query->with('merk'))
        ->when($hasCategoriesTable, fn ($query) => $query->with('kategori'))
        ->where('is_active', true)
        ->whereKeyNot($laptop->getKey())
        ->latest()
        ->limit(3)
        ->get()
        ->map(fn (Laptop $item) => $formatLaptopCard($item, $hasCategoriesTable, $hasBrandsTable));

    $specHighlights = array_values(array_filter([
        [
            'icon' => 'memory',
            'accent' => 'text-primary',
            'title' => $laptop->processor ?: 'Modern Chipset',
            'description' => 'Processor utama untuk performa kerja berat dan multitasking.',
            'span' => 'md:col-span-2',
            'minHeight' => 'min-h-[300px]',
        ],
        [
            'icon' => 'developer_board',
            'accent' => 'text-tertiary',
            'title' => $laptop->ram ? $laptop->ram . 'GB' : 'Configurable',
            'description' => 'Kapasitas RAM untuk menjaga workflow tetap responsif.',
        ],
        [
            'icon' => 'hard_drive',
            'accent' => 'text-secondary',
            'title' => $laptop->storage ?: 'SSD Storage',
            'description' => 'Media penyimpanan cepat untuk project, file, dan aplikasi.',
        ],
    ]));

    $technicalSpecs = array_values(array_filter([
        ['label' => 'Processor', 'value' => $laptop->processor],
        ['label' => 'Memory', 'value' => $laptop->ram ? $laptop->ram . 'GB unified memory' : null],
        ['label' => 'Storage', 'value' => $laptop->storage],
        ['label' => 'Display', 'value' => $laptop->display],
        ['label' => 'Graphics', 'value' => $laptop->graphics],
        ['label' => 'Stock', 'value' => $laptop->stock !== null ? $laptop->stock . ' unit tersedia' : null],
    ]));

    return view('laptops.show', [
        'laptop' => [
            'name' => $laptop->name,
            'slug' => $laptop->slug,
            'price' => 'Rp ' . number_format((float) $laptop->price, 0, ',', '.'),
            'price_numeric' => (float) $laptop->price,
            'image' => $resolveLaptopImage($laptop->image),
            'alt' => $laptop->name,
            'description' => $laptop->description ?: 'Laptop ini dirancang untuk performa tinggi, desain rapi, dan penggunaan profesional sehari-hari.',
            'badge_label' => ($hasCategoriesTable ? $laptop->kategori?->name : null) ?? 'New Arrival',
            'category' => $hasCategoriesTable ? $laptop->kategori?->name : null,
            'brand' => $hasBrandsTable ? $laptop->merk?->name : null,
            'processor' => $laptop->processor ?: 'High-performance processor',
            'ram' => $laptop->ram ? $laptop->ram . 'GB' : 'Configurable RAM',
            'storage' => $laptop->storage ?: 'Fast SSD storage',
            'display' => $laptop->display ?: 'High-resolution display',
            'graphics' => $laptop->graphics ?: 'Integrated / dedicated graphics',
            'stock_label' => $laptop->stock > 0 ? 'Stok tersedia' : 'Cek ketersediaan',
            'color_label' => 'Tersedia sesuai stok dan varian toko',
            'breadcrumbs' => [
                ['label' => 'Home', 'href' => url('/')],
                ['label' => 'Catalog', 'href' => route('catalog.index')],
            ],
            'feature_stats' => [
                [
                    'label' => 'Architecture',
                    'value' => $laptop->processor ?: 'Modern chipset',
                ],
                [
                    'label' => 'Graphics',
                    'value' => $laptop->graphics ?: 'Integrated GPU',
                ],
            ],
            'display_panel' => [
                'title' => $laptop->display ?: 'Visual Experience',
                'description' => 'Panel laptop ini dirancang untuk detail tajam, warna nyaman dilihat, dan workflow yang tetap fokus dalam sesi panjang.',
                'stats' => [
                    [
                        'label' => 'Storage',
                        'value' => $laptop->storage ?: 'Fast SSD',
                    ],
                    [
                        'label' => 'Category',
                        'value' => ($hasCategoriesTable ? $laptop->kategori?->name : null) ?: 'Laptop',
                    ],
                ],
                'image' => $resolveLaptopImage($laptop->image) ?: $fallbackLaptopImage,
            ],
        ],
        'specHighlights' => $specHighlights,
        'technicalSpecs' => $technicalSpecs,
        'relatedLaptops' => $relatedLaptops,
    ]);
})->name('laptops.show');

Route::get('/laporan/laptops/pdf', function () {
    $laptops = Laptop::with(['merk', 'kategori'])->get();

    $pdf = Pdf::loadView('reports.laptops-pdf', [
        'laptops' => $laptops,
    ]);

    return $pdf->download('laporan-katalog-laptop.pdf');
})->name('reports.laptops.pdf');
