document.addEventListener('DOMContentLoaded', () => {
    // Add simple reveal animation for feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    
    const revealCards = () => {
        featureCards.forEach((card, index) => {
            const cardTop = card.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (cardTop < windowHeight - 50) {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    };

    // Initialize initial state
    featureCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.5s ease-out';
    });

    // Run on scroll and load
    window.addEventListener('scroll', revealCards);
    revealCards();
});
