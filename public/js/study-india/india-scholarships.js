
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
    document.querySelectorAll('.india-scholarship-search, .india-scholarship-results-search-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const input = form.querySelector('input[name="search"]');
            if (input) input.value = input.value.trim();
        });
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
    const filterNames = [
        'education_qualification', 'gender', 'community', 'religion',
        'annual_percentage', 'income', 'disability', 'sports',
        'exservice_men', 'india'
    ];

    const hasSearch = params.has('search');
    const hasFilters = filterNames.some(name => params.has(name) && params.get(name) !== '');

    // Detect Category Navigation
    const categoryClicked = sessionStorage.getItem('indiaScholarshipCategoryClicked');
    if (categoryClicked) sessionStorage.removeItem('indiaScholarshipCategoryClicked');

    // Smooth Scroll to Scholarship Results
    function scrollToSection(section, delay = 150) {
        if (!section) return;

        window.setTimeout(() => {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, delay);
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

});
