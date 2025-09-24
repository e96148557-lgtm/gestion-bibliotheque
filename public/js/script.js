document.addEventListener('DOMContentLoaded', () => {
    // Fonctionnalité de l'en-tête "sticky"
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Animation de fondu et de zoom pour les cartes de fonctionnalités
    const featureCards = document.querySelectorAll('.feature-card');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.5
    });

    featureCards.forEach(card => {
        observer.observe(card);
    });
});