const navigationToggle = document.querySelector('[data-nav-toggle]');
const navigationPanel = document.querySelector('[data-nav-panel]');
const navigationBackdrop = document.querySelector('[data-nav-backdrop]');

if (navigationToggle && navigationPanel && navigationBackdrop) {
    const setNavigationOpen = (isOpen) => {
        navigationPanel.classList.toggle('-translate-x-full', !isOpen);
        navigationBackdrop.classList.toggle('hidden', !isOpen);
        navigationToggle.setAttribute('aria-expanded', String(isOpen));
    };

    navigationToggle.addEventListener('click', () => {
        setNavigationOpen(navigationToggle.getAttribute('aria-expanded') !== 'true');
    });

    navigationBackdrop.addEventListener('click', () => {
        setNavigationOpen(false);
    });

    navigationPanel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setNavigationOpen(false));
    });
}
