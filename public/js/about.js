
/* ============================================================
   IGNITION EDUTECH - ABOUT PAGE SCROLL ANIMATIONS
============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    const aboutPage = document.querySelector('.ign-about-page');

    if (!aboutPage) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reducedMotion) return;

    const revealElements = aboutPage.querySelectorAll(
        '.ign-about-vm-card, ' +
        '.ign-about-process-step, ' +
        '.ign-about-why-card, ' +
        '.ign-about-service-card, ' +
        '.ign-about-belief, ' +
        '.ign-about-final-cta'
    );

    revealElements.forEach(function (element, index) {

        element.classList.add('ign-about-reveal');

        if (
            element.classList.contains('ign-about-why-card') ||
            element.classList.contains('ign-about-vm-card') ||
            element.classList.contains('ign-about-service-card')
        ) {
            element.style.setProperty(
                '--ign-about-delay',
                (index % 3) * 100 + 'ms'
            );
        }
    });

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add('ign-about-visible');

                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(function (element) {
        observer.observe(element);
    });

});
