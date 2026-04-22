// Custom animations and interactions for GuyStock

// Initialize AOS (Animate On Scroll)
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Load More functionality for gallery (placeholder)
const loadMoreBtn = document.querySelector('#gallery .btn');
if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', function() {
        // In a real implementation, this would load more images via AJAX
        alert('Load More functionality would load additional images here.');
    });
}

// Form submission (placeholder)
const contactForm = document.querySelector('#contact form');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for your message! We will get back to you soon.');
        this.reset();
    });
}

// Add some custom hover effects
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.boxShadow = '0 15px 35px rgba(138, 43, 226, 0.4)';
    });
    item.addEventListener('mouseleave', function() {
        this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.3)';
    });
});
