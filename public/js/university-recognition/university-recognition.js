// UNIVERSITY RECOGNITION PAGE JAVASCRIPT

document.addEventListener('DOMContentLoaded', function () {

    // 1. Smooth Section Navigation
    document.querySelectorAll('.ur-page a[href^="#"]').forEach(link => {
        link.addEventListener('click', function (event) {
            const targetId = this.getAttribute('href');
            if (!targetId || targetId === '#') return;

            const target = document.querySelector(targetId);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // 2. FAQ - Keep Only One Item Open
    const faqItems = document.querySelectorAll('.ur-faq-item');

    faqItems.forEach(item => {
        item.addEventListener('toggle', function () {
            if (!this.open) return;

            faqItems.forEach(otherItem => {
                if (otherItem !== item) otherItem.open = false;
            });
        });
    });

    // 3. University Directory Elements
    const searchInput = document.getElementById('urUniversitySearch');
    const searchButton = document.getElementById('urSearchButton');
    const modeFilter = document.getElementById('urModeFilter');
    const resetButton = document.getElementById('urResetFilters');
    const universityCards = Array.from(document.querySelectorAll('.ur-university-card'));
    const visibleCount = document.getElementById('urVisibleCount');
    const noResults = document.getElementById('urNoResults');

    if (!searchInput || !modeFilter || !resetButton) return;

    // 4. Normalize Search Text
    function normalizeText(value) {
        return (value || '').toString().trim().toLowerCase().replace(/\s+/g, ' ');
    }

    // 5. Filter Universities
    function filterUniversities() {
        const searchValue = normalizeText(searchInput.value);
        const selectedMode = normalizeText(modeFilter.value);
        let count = 0;

        universityCards.forEach(card => {
            const universityName = normalizeText(card.dataset.name);
            const universityMode = normalizeText(card.dataset.mode);

            const matchesSearch = !searchValue || universityName.includes(searchValue);
            const matchesMode = !selectedMode || universityMode.includes(selectedMode);
            const isVisible = matchesSearch && matchesMode;

            if (isVisible) {
                card.style.removeProperty('display');
                count++;
            } else {
                card.style.setProperty('display', 'none', 'important');
            }
        });

        // Update University Count
        if (visibleCount) visibleCount.textContent = count;

        // Toggle No-Results Message
        if (noResults) noResults.hidden = count > 0;
    }

    // 6. Search Button Click
    if (searchButton) {
        searchButton.addEventListener('click', function () {
            filterUniversities();

            const universityGrid = document.getElementById('urUniversityGrid');
            if (universityGrid) {
                universityGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // 7. Search on Enter Key
    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            filterUniversities();
        }
    });

    // 8. Live Search While Typing
    searchInput.addEventListener('input', filterUniversities);

    // 9. Education Mode Filter
    modeFilter.addEventListener('change', filterUniversities);

    // 10. Reset All Filters
    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        modeFilter.value = '';
        filterUniversities();
        searchInput.focus();
    });

    // 11. Initial Directory Display
    filterUniversities();

});