document.addEventListener('DOMContentLoaded', () => {
 
    if(document.querySelector('.carousel')) {
    const track = document.querySelector('.carousel-track');
    const items = Array.from(track.children);
    const prevButton = document.querySelector('.prev');
    const nextButton = document.querySelector('.next');
    const gap = parseFloat(getComputedStyle(track).gap) || 0; 
    let currentIndex = 0;
    const autoplayInterval = 3000;
    let autoplay;

    function updateCarousel() {
        const itemWidth = items[0].getBoundingClientRect().width; 
        const newPosition = -(itemWidth + gap) * currentIndex;
        track.style.transform = `translateX(${newPosition}px)`;
    }

    function moveToNext() {
        if (currentIndex < items.length - 1) {
            currentIndex++;
        } else {
            currentIndex = 0; 
        }
        updateCarousel();
    }

    function startAutoplay() {
        autoplay = setInterval(() => {
            moveToNext();
        }, autoplayInterval);
    }

    function stopAutoplay() {
        clearInterval(autoplay);
    }

    prevButton.addEventListener('click', () => {
        stopAutoplay(); 
        if (currentIndex > 0) {
            currentIndex--;
        } else {
            currentIndex = items.length - 1; 
        }
        updateCarousel();
        startAutoplay();
    });

    nextButton.addEventListener('click', () => {
        stopAutoplay(); 
        moveToNext();
        startAutoplay(); 
    });

    
    window.addEventListener('resize', updateCarousel);

    startAutoplay();
    }
    
});
