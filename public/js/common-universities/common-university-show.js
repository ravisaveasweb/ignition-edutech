document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const page = document.querySelector(".cu-profile-page");
    if (!page) return;

    /* START: FAQ ACCORDION */
    const faqList = page.querySelector(".cu-profile-faq-list");

    if (faqList) {
        const faqItems = Array.from(
            faqList.querySelectorAll(".cu-profile-faq-item")
        );

        faqItems.forEach(function (item, index) {
            const question = item.querySelector(".cu-profile-faq-question");
            const answer = item.querySelector(".cu-profile-faq-answer");

            if (!question || !answer) return;

            const answerId = answer.id || `cu-profile-faq-answer-${index + 1}`;
            answer.id = answerId;

            question.setAttribute("aria-controls", answerId);

            const isOpen = item.classList.contains("is-open");
            question.setAttribute("aria-expanded", String(isOpen));
            answer.hidden = !isOpen;
        });

        faqList.addEventListener("click", function (event) {
            const question = event.target.closest(
                ".cu-profile-faq-question"
            );

            if (!question || !faqList.contains(question)) return;

            const currentItem = question.closest(".cu-profile-faq-item");
            const currentAnswer = currentItem?.querySelector(
                ".cu-profile-faq-answer"
            );

            if (!currentItem || !currentAnswer) return;

            const shouldOpen = !currentItem.classList.contains("is-open");

            faqItems.forEach(function (item) {
                const itemQuestion = item.querySelector(
                    ".cu-profile-faq-question"
                );
                const itemAnswer = item.querySelector(
                    ".cu-profile-faq-answer"
                );

                if (!itemQuestion || !itemAnswer) return;

                const isCurrent = item === currentItem;

                item.classList.toggle(
                    "is-open",
                    isCurrent && shouldOpen
                );

                itemQuestion.setAttribute(
                    "aria-expanded",
                    String(isCurrent && shouldOpen)
                );

                itemAnswer.hidden = !(isCurrent && shouldOpen);
            });
        });
    }
    /* END: FAQ ACCORDION */


    /* START: PROGRAM FILTERS */
    const filterContainer = page.querySelector(".cu-profile-program-filter");
    const programGrid = page.querySelector(".cu-profile-program-grid");

    if (filterContainer && programGrid) {
        const filterButtons = Array.from(
            filterContainer.querySelectorAll(
                ".cu-profile-program-tab[data-program-filter]"
            )
        );

        const programCards = Array.from(
            programGrid.querySelectorAll(
                ".cu-profile-program-card[data-program-level]"
            )
        );

        function applyProgramFilter(selectedLevel) {
            programCards.forEach(function (card) {
                const cardLevel = card.dataset.programLevel || "";
                const showCard =
                    selectedLevel === "all" ||
                    cardLevel === selectedLevel;

                card.hidden = !showCard;
            });
        }

        function setActiveFilter(activeButton) {
            filterButtons.forEach(function (button) {
                const isActive = button === activeButton;

                button.classList.toggle("is-active", isActive);
                button.setAttribute("aria-pressed", String(isActive));
            });
        }

        const initialButton =
            filterButtons.find(function (button) {
                return button.classList.contains("is-active");
            }) ||
            filterButtons.find(function (button) {
                return button.dataset.programFilter === "all";
            });

        if (initialButton) {
            setActiveFilter(initialButton);
            applyProgramFilter(
                initialButton.dataset.programFilter || "all"
            );
        } else {
            applyProgramFilter("all");
        }

        filterContainer.addEventListener("click", function (event) {
            const button = event.target.closest(
                ".cu-profile-program-tab[data-program-filter]"
            );

            if (!button || !filterContainer.contains(button)) return;

            setActiveFilter(button);
            applyProgramFilter(button.dataset.programFilter || "all");
        });
    }
    /* END: PROGRAM FILTERS */


    /* START: SCROLL REVEAL */
    const animatedElements = page.querySelectorAll(".cu-profile-animate");

    const prefersReducedMotion =
        window.matchMedia &&
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (
        animatedElements.length &&
        !prefersReducedMotion &&
        "IntersectionObserver" in window
    ) {
        const revealObserver = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            },
            {
                threshold: 0.1,
                rootMargin: "0px 0px -30px 0px"
            }
        );

        animatedElements.forEach(function (element) {
            revealObserver.observe(element);
        });
    } else {
        animatedElements.forEach(function (element) {
            element.classList.add("is-visible");
        });
    }
    /* END: SCROLL REVEAL */


    /* START: COUNSELLING POPUP */
    // The existing enquiry-popup script handles .ign-enquiry-popup-trigger.
    /* END: COUNSELLING POPUP */
});