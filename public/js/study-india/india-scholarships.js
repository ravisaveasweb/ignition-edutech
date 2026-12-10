
document.addEventListener('DOMContentLoaded', function () {

    // FAQ Accordion
    const faqList = document.querySelector('.india-scholarship-faq-list');
    if (faqList) {
        faqList.addEventListener('click', function (event) {
            const question = event.target.closest('.india-scholarship-faq-question');
            if (!question || !faqList.contains(question)) return;

            const selectedItem = question.closest('.india-scholarship-faq-item');
            const isActive = selectedItem.classList.contains('active');

            faqList.querySelectorAll('.india-scholarship-faq-item').forEach(function (item) {
                item.classList.remove('active');
                item.querySelector('.india-scholarship-faq-question')?.setAttribute('aria-expanded', 'false');
            });

            // Toggle selected FAQ
            if (!isActive) {
                selectedItem.classList.add('active');
                question.setAttribute('aria-expanded', 'true');
            }
        });
    }

    // Trim Search Input Before Submission
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('.india-scholarship-search, .india-scholarship-results-search-form');
        if (!form) return;

        const input = form.querySelector('input[name="search"]');
        if (input) input.value = input.value.trim();
    });

    // Filter Form Submission Feedback
    const filterForm = document.querySelector('.india-scholarship-filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function () {
            const button = filterForm.querySelector('.india-scholarship-filter-button');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Applying Filters...';
                button.setAttribute('aria-busy', 'true');
            }
        });
    }

    // Highlight Selected Filters
    document.querySelectorAll('.india-scholarship-filter-form select').forEach(function (select) {
        const updateSelection = () => select.classList.toggle('india-scholarship-filter-selected', select.value !== '');
        updateSelection();
        select.addEventListener('change', updateSelection);
    });

    // Detect Search and Active Filters
    const params = new URLSearchParams(window.location.search);
    const filterNames = ['education_qualification', 'gender', 'community', 'religion', 'annual_percentage', 'income', 'disability', 'sports', 'exservice_men', 'india'];
    const hasSearch = params.has('search');
    const hasFilters = filterNames.some(name => params.has(name) && params.get(name) !== '');

    // Detect Category Navigation
    const categoryClicked = sessionStorage.getItem('indiaScholarshipCategoryClicked');
    if (categoryClicked) sessionStorage.removeItem('indiaScholarshipCategoryClicked');

    // Smooth Scroll to Section
    function scrollToSection(section, delay = 150) {
        if (!section) return;
        window.setTimeout(() => section.scrollIntoView({ behavior: 'smooth', block: 'start' }), delay);
    }

    if (hasSearch || hasFilters || categoryClicked) {
        scrollToSection(document.getElementById('scholarship-filters'));
    }

    // Store Category Click Before Navigation
    document.querySelectorAll('.india-scholarship-category-card').forEach(function (card) {
        card.addEventListener('click', function () {
            sessionStorage.setItem('indiaScholarshipCategoryClicked', 'true');
        });
    });

    // Smooth Scroll to Selected Scholarship Eligibility
    if (window.location.hash === '#india-scholarship-eligibility') {
        scrollToSection(document.getElementById('india-scholarship-eligibility'));
    }

    // AJAX Pagination
    let activeRequest = null;

    async function loadScholarshipPage(url, updateHistory = true) {
        const currentResults = document.querySelector('.india-scholarship-results');
        if (!currentResults) {
            window.location.href = url;
            return;
        }

        // Cancel Previous Request
        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();

        currentResults.classList.add('is-loading');
        currentResults.setAttribute('aria-busy', 'true');
        currentResults.style.backgroundColor = 'transparent';

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: activeRequest.signal
            });

            if (!response.ok) throw new Error('Unable to load scholarship records.');

            const html = await response.text();
            const parser = new DOMParser();
            const newDocument = parser.parseFromString(html, 'text/html');
            const newResults = newDocument.querySelector('.india-scholarship-results');

            if (!newResults) throw new Error('Scholarship results container not found.');

            // Replace Only Scholarship Results
            currentResults.replaceWith(newResults);

            // Smooth Scroll to Updated Results
            requestAnimationFrame(() => {
                document.querySelector('.india-scholarship-results')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });

            // Update Browser URL Without Reloading
            if (updateHistory) {
                window.history.pushState({ ajaxScholarshipPagination: true }, '', url);
            }

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('AJAX Pagination Error:', error);

            // Fallback to Normal Laravel Pagination
            window.location.href = url;

        } finally {
            activeRequest = null;

            // Remove Loading State
            const updatedResults = document.querySelector('.india-scholarship-results');
            if (updatedResults) {
                updatedResults.classList.remove('is-loading');
                updatedResults.removeAttribute('aria-busy');
                updatedResults.style.backgroundColor = '';
            }
        }
    }

    // Intercept Pagination Clicks
    document.addEventListener('click', function (event) {
        const link = event.target.closest('.isp-pagination a');
        if (!link) return;

        // Allow New Tabs and Modified Clicks
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        loadScholarshipPage(url.href);
    });

    // Support Browser Back and Forward Buttons
    window.addEventListener('popstate', function () {
        loadScholarshipPage(window.location.href, false);
    });

});
