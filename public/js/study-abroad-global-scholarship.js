document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('.sa-global-scholarship');
    if (!root) return;

    // Elements
    const heroSearch = document.getElementById('globalScholarshipHeroSearch');
    const directorySearch = document.getElementById('globalScholarshipSearch');
    const heroSearchBtn = document.getElementById('globalScholarshipHeroSearchBtn');
    const clearAllBtn = document.getElementById('globalScholarshipClearAll');
    const activeFilterContainer = document.getElementById('globalScholarshipActiveFilters');
    const paginationContainer = root.querySelector('.sa-global-scholarship-pagination');
    const directorySection = document.getElementById('globalScholarshipDirectory') || root.querySelector('.sa-global-scholarship-results-area');
    const dropdowns = Array.from(root.querySelectorAll('.sgs-filter-dropdown'));
    const triggers = Array.from(root.querySelectorAll('.sgs-filter-trigger'));
    const closeButtons = Array.from(root.querySelectorAll('.sgs-filter-close'));
    const applyButtons = Array.from(root.querySelectorAll('.sgs-apply-dropdown'));
    const dropdownInputs = Array.from(root.querySelectorAll('input[data-dropdown-type]'));

    // Filter Types
    const filterTypes = ['country', 'degree', 'subject', 'funding'];
    const SCROLL_FLAG_KEY = 'sgsShouldAutoScroll';

    // Get selected values
    function getSelectedValues(type) {
        const values = [];
        root.querySelectorAll('input[data-dropdown-type="' + type + '"]').forEach(function (input) {
            if (input.checked && !values.includes(input.value)) values.push(input.value);
        });
        return values;
    }

    // Synchronize changed input
    function synchronizeChangedInput(changedInput) {
        if (!changedInput) return;

        const type = changedInput.dataset.dropdownType;
        const value = changedInput.value;
        const checked = changedInput.checked;

        if (!type || value === undefined) return;

        root.querySelectorAll('input[data-dropdown-type="' + type + '"]').forEach(function (input) {
            if (input.value === value) input.checked = checked;
        });
    }

    // Update selected count
    function updateSelectedCount(dropdown) {
        if (!dropdown) return;

        const inputs = dropdown.querySelectorAll('input[data-dropdown-type]:checked');
        const countElement = dropdown.querySelector('.sgs-selected-count strong');

        if (countElement) countElement.textContent = inputs.length;
    }


    // Update dropdown trigger labels
    function updateDropdownTrigger(dropdown) {
        if (!dropdown) return;

        const type = dropdown.dataset.dropdown;
        const triggerLeft = dropdown.querySelector('.sgs-filter-trigger-left');
        const triggerLabel = triggerLeft?.lastElementChild;

        if (!triggerLabel || !type) return;

        const defaultLabels = {
            country: 'Country',
            degree: 'Degree',
            subject: 'Subject',
            funding: 'Funding'
        };

        const selectedValues = getSelectedValues(type);

        triggerLabel.textContent = selectedValues.length
            ? selectedValues[0] + (selectedValues.length > 1 ? ' +' + (selectedValues.length - 1) : '')
            : defaultLabels[type];
    }

    // Update all dropdown counts and labels
    function updateAllSelectedCounts() {
        dropdowns.forEach(function (dropdown) {
            updateSelectedCount(dropdown);
            updateDropdownTrigger(dropdown);
        });
    }


    // Close all dropdowns
    function closeAllDropdowns(except = null) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) dropdown.classList.remove('open');
        });
    }

    // Check if URL has active search, filter, or page params
    function hasSearchOrFilterParams() {
        const params = new URLSearchParams(window.location.search);
        if (params.get('search')?.trim()) return true;
        if (params.get('page')) return true;

        return filterTypes.some(function (type) {
            return params.getAll(type + '[]').length > 0 || Boolean(params.get(type));
        });
    }

    // Smooth auto-scroll to directory/results
    function scrollToResults(behavior = 'smooth') {
        if (!directorySection) return;

        const offset = 24;
        const targetY = directorySection.getBoundingClientRect().top + window.scrollY - offset;

        window.scrollTo({
            top: Math.max(0, targetY),
            behavior: behavior
        });
    }

    // Navigate with auto-scroll flag
    
    function navigateToUrl(url) {
        try {
            sessionStorage.setItem(SCROLL_FLAG_KEY, '1');
        } catch (e) { }
        window.location.href = url;
    }

    // Build filter URL
    function buildFilterUrl() {
        const params = new URLSearchParams(window.location.search);
        params.delete('page');

        // Remove existing filters
        filterTypes.forEach(function (type) {
            params.delete(type);
            params.delete(type + '[]');
        });

        // Add current filters
        filterTypes.forEach(function (type) {
            const values = getSelectedValues(type);
            values.forEach(function (value) {
                params.append(type + '[]', value);
            });
        });

        // Search
        const directoryValue = directorySearch?.value.trim() || '';
        const heroValue = heroSearch?.value.trim() || '';
        const searchValue = directoryValue || heroValue;


        if (searchValue) {
            params.set('search', searchValue);
        } else {
            params.delete('search');
        }

        const query = params.toString();
        return window.location.pathname + (query ? '?' + query : '');
    }

    // Apply filters
    function applyFilters() {
        const searchValue = (directorySearch?.value || '').trim();
        const hasFilters = filterTypes.some(type => getSelectedValues(type).length > 0);

        if (searchValue || hasFilters) {
            sessionStorage.setItem(SCROLL_FLAG_KEY, '1');
        } else {
            sessionStorage.removeItem(SCROLL_FLAG_KEY);
        }

        navigateToUrl(buildFilterUrl());
    }

    // Pagination auto-scroll on click
    if (paginationContainer) {
        paginationContainer.addEventListener('click', function (event) {
            const link = event.target.closest('a[href]');
            if (link) {
                try {
                    sessionStorage.setItem(SCROLL_FLAG_KEY, '1');
                } catch (e) { }
                return;
            }

            const button = event.target.closest('button[data-page]');
            if (button) {
                event.preventDefault();
                const page = button.dataset.page;
                const params = new URLSearchParams(window.location.search);
                if (page) {
                    params.set('page', page);
                } else {
                    params.delete('page');
                }
                const query = params.toString();
                navigateToUrl(window.location.pathname + (query ? '?' + query : ''));
            }
        });
    }

    // Search synchronization
    if (heroSearch && directorySearch) {
        heroSearch.addEventListener('input', function () {
            directorySearch.value = this.value;
        });

        directorySearch.addEventListener('input', function () {
            heroSearch.value = this.value;
        });
    }

    // Hero search Enter
    if (heroSearch) {
        heroSearch.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyFilters();
            }
        });
    }

    // Directory search Enter
    if (directorySearch) {
        directorySearch.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyFilters();
            }
        });
    }

    // Hero search button
    if (heroSearchBtn) {
        heroSearchBtn.addEventListener('click', function (event) {
            event.preventDefault();
            applyFilters();
        });
    }

    // Dropdown triggers
    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const dropdown = this.closest('.sgs-filter-dropdown');
            if (!dropdown) return;

            const isOpen = dropdown.classList.contains('open');
            closeAllDropdowns(dropdown);
            dropdown.classList.toggle('open', !isOpen);
        });
    });

    // Close button
    closeButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const dropdown = this.closest('.sgs-filter-dropdown');
            if (dropdown) dropdown.classList.remove('open');
        });
    });

    // Stop menu click
    dropdowns.forEach(function (dropdown) {
        const menu = dropdown.querySelector('.sgs-filter-menu');
        if (!menu) return;

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

    // Outside click
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.sgs-filter-dropdown')) closeAllDropdowns();
    });

    // Escape key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeAllDropdowns();
    });


    // Dropdown search - keep selected options visible
    root.querySelectorAll('.sgs-dropdown-search').forEach(function (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchValue = this.value.trim().toLowerCase();
            const menu = this.closest('.sgs-filter-menu');
            if (!menu) return;

            menu.querySelectorAll('.sgs-filter-option').forEach(function (option) {
                const input = option.querySelector('input[data-dropdown-type]');
                const text = option.querySelector('.sgs-option-name')?.textContent.trim().toLowerCase() || '';

                option.style.display = (input?.checked || !searchValue || text.includes(searchValue)) ? '' : 'none';
            });
        });
    });



    // Filter option change
    dropdownInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            synchronizeChangedInput(this);
            updateAllSelectedCounts();
        });
    });

    // Apply dropdown button
    applyButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const filterType = this.dataset.applyFilter;
            if (!filterType) return;

            updateAllSelectedCounts();
            applyFilters();
        });
    });

    // Clear all filters
    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', function (event) {
            event.preventDefault();

            const baseUrl = this.getAttribute('href') || window.location.pathname;
            navigateToUrl(baseUrl);
        });
    }

    // Active filter chip removal
    if (activeFilterContainer) {
        activeFilterContainer.addEventListener('click', function (event) {
            const button = event.target.closest('.sa-global-scholarship-filter-chip button');
            if (!button) return;

            event.preventDefault();

            const chip = button.closest('.sa-global-scholarship-filter-chip');
            if (!chip) return;

            const filterType = chip.dataset.filterType;
            const filterValue = chip.dataset.filterValue;
            if (!filterType || !filterValue) return;

            const params = new URLSearchParams(window.location.search);
            params.delete('page');

            let values = params.getAll(filterType + '[]');

            if (!values.length) {
                const singleValue = params.get(filterType);
                if (singleValue) values = [singleValue];
            }

            params.delete(filterType + '[]');
            params.delete(filterType);

            values.filter(function (value) {
                return value !== filterValue;
            }).forEach(function (value) {
                params.append(filterType + '[]', value);
            });

            const query = params.toString();
            navigateToUrl(window.location.pathname + (query ? '?' + query : ''));
        });
    }

    // Reset dropdown search
    function resetDropdownSearch(dropdown) {
        if (!dropdown) return;

        const searchInput = dropdown.querySelector('.sgs-dropdown-search');
        if (searchInput) searchInput.value = '';

        dropdown.querySelectorAll('.sgs-filter-option').forEach(function (option) {
            option.style.display = '';
        });
    }

    // Reset other dropdown searches
    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const currentDropdown = this.closest('.sgs-filter-dropdown');

            dropdowns.forEach(function (dropdown) {
                if (dropdown !== currentDropdown) resetDropdownSearch(dropdown);
            });
        });
    });

    // Initialize filters from URL
    function initializeFromUrl() {
        const params = new URLSearchParams(window.location.search);

        filterTypes.forEach(function (type) {
            let values = params.getAll(type + '[]');

            if (!values.length) {
                const singleValue = params.get(type);
                if (singleValue) values = [singleValue];
            }

            root.querySelectorAll('input[data-dropdown-type="' + type + '"]').forEach(function (input) {
                input.checked = values.includes(input.value);
            });
        });

        const searchValue = params.get('search') || '';

        if (heroSearch) heroSearch.value = searchValue;
        if (directorySearch) directorySearch.value = searchValue;

        updateAllSelectedCounts();
    }

    // Remove client-side card filtering
    root.querySelectorAll('.sa-global-scholarship-card').forEach(function (card) {
        card.classList.remove('hidden');
    });

    // Initialize
    initializeFromUrl();
    updateAllSelectedCounts();

    // Auto-scroll after search/filter/pagination redirect
    let shouldScroll = false;
    try {
        shouldScroll = sessionStorage.getItem(SCROLL_FLAG_KEY) === '1';
        if (shouldScroll) sessionStorage.removeItem(SCROLL_FLAG_KEY);
    } catch (e) { }

    if (shouldScroll) {
        requestAnimationFrame(function () {
            setTimeout(function () {
                scrollToResults('smooth');
            }, 70);
        });
    }

    // Directory search button
    const directorySearchForm = root.querySelector('.sa-global-scholarship-directory-search');

    if (directorySearchForm) {
        directorySearchForm.addEventListener('submit', function () {
            const searchValue = (directorySearch?.value || '').trim();

            if (searchValue) {
                sessionStorage.setItem(SCROLL_FLAG_KEY, '1');
            } else {
                sessionStorage.removeItem(SCROLL_FLAG_KEY);
            }
        });
    }
});