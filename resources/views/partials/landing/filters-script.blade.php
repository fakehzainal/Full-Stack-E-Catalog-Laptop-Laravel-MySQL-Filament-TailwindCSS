<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('filters-form');

        if (!form) {
            return;
        }

        const allCategoriesInput = form.querySelector('input[name="all_categories"]');
        const categoryInputs = Array.from(form.querySelectorAll('input[name="categories[]"]'));
        const allCategoryOption = form.querySelector('[data-all-category-option]');
        const categoryOptions = Array.from(form.querySelectorAll('[data-category-option]'));
        const maxPriceRange = document.getElementById('max-price-range');
        const maxPriceDisplay = document.getElementById('max-price-display');

        if (!allCategoriesInput || categoryInputs.length === 0) {
            if (maxPriceRange && maxPriceDisplay) {
                maxPriceRange.addEventListener('input', () => {
                    maxPriceDisplay.textContent = `Rp ${Number(maxPriceRange.value).toLocaleString('id-ID')}`;
                });
            }

            return;
        }

        const activeClasses = ['bg-blue-600', 'text-white'];
        const inactiveClasses = ['text-slate-500', 'dark:text-slate-400', 'hover:bg-slate-200', 'dark:hover:bg-slate-800'];

        const syncCategoryPills = () => {
            const allPill = allCategoryOption?.querySelector('[data-category-pill]');

            if (allPill) {
                allPill.classList.remove(...activeClasses, ...inactiveClasses);
                allPill.classList.add(...(allCategoriesInput.checked ? activeClasses : inactiveClasses));
            }

            categoryOptions.forEach((option) => {
                const input = option.querySelector('input[name="categories[]"]');
                const pill = option.querySelector('[data-category-pill]');

                if (!input || !pill) {
                    return;
                }

                pill.classList.remove(...activeClasses, ...inactiveClasses);
                pill.classList.add(...(input.checked ? activeClasses : inactiveClasses));
            });
        };

        allCategoriesInput.addEventListener('change', () => {
            if (allCategoriesInput.checked) {
                categoryInputs.forEach((input) => {
                    input.checked = false;
                });
            }

            syncCategoryPills();
        });

        categoryInputs.forEach((input) => {
            input.addEventListener('change', () => {
                if (input.checked) {
                    allCategoriesInput.checked = false;
                }

                if (!categoryInputs.some((categoryInput) => categoryInput.checked)) {
                    allCategoriesInput.checked = true;
                }

                syncCategoryPills();
            });
        });

        if (maxPriceRange && maxPriceDisplay) {
            maxPriceRange.addEventListener('input', () => {
                maxPriceDisplay.textContent = `Rp ${Number(maxPriceRange.value).toLocaleString('id-ID')}`;
            });
        }

        syncCategoryPills();
    });
</script>
