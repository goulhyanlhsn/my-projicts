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

// Navbar background change on scroll
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.navbar');
  if (window.scrollY > 50) {
    navbar.style.backgroundColor = 'rgba(0, 0, 0, 0.95)';
  } else {
    navbar.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
  }
});

// Menu card hover effect enhancement
document.querySelectorAll('.menu-card').forEach(card => {
  card.addEventListener('mouseenter', function() {
    this.style.transform = 'translateY(-10px) scale(1.02)';
  });

  card.addEventListener('mouseleave', function() {
    this.style.transform = 'translateY(0) scale(1)';
  });
});

// Gallery image lightbox effect (simple)
document.querySelectorAll('.gallery-img').forEach(img => {
  img.addEventListener('click', function() {
    // Simple zoom effect
    if (this.style.transform === 'scale(1.1)') {
      this.style.transform = 'scale(1)';
    } else {
      this.style.transform = 'scale(1.1)';
    }
  });
});

// Form validation for contact (if added later)
function validateForm() {
  // Placeholder for form validation
  console.log('Form validation placeholder');
}

// WhatsApp order button tracking
document.querySelector('.btn-success').addEventListener('click', function() {
  // Track WhatsApp orders
  console.log('WhatsApp order clicked');
});

// Lazy loading for images (basic implementation)
const images = document.querySelectorAll('img[data-src]');
const imageObserver = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const img = entry.target;
      img.src = img.dataset.src;
      img.classList.remove('lazy');
      observer.unobserve(img);
    }
  });
});

images.forEach(img => imageObserver.observe(img));

// Console log for debugging
console.log('Chicken Delight website loaded successfully!');
