/* EduPro LMS main.js */
(function() {
  'use strict';

  const header = document.getElementById('site-header');
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobile-menu');

  if (header) {
    window.addEventListener('scroll', function() {
      header.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });
  }

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', function() {
      const open = mobileMenu.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', open);
    });
  }

  // Reveal on scroll
  const io = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.reveal').forEach(function(el) { io.observe(el); });

  // Enroll button feedback
  document.querySelectorAll('.btn-enroll').forEach(function(btn) {
    btn.addEventListener('click', function() {
      btn.textContent = '✓ Added!';
      btn.style.background = 'var(--color-purple)';
      btn.style.color = 'white';
      setTimeout(function() {
        btn.textContent = 'Enroll Now';
        btn.style.background = '';
        btn.style.color = '';
      }, 2000);
    });
  });
})();
