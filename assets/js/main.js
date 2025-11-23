// Basic enhancements
document.addEventListener('DOMContentLoaded', () => {
  const dropdowns = document.querySelectorAll('.dropdown');
  dropdowns.forEach(d => {
    d.addEventListener('mouseenter', () => d.classList.add('open'));
    d.addEventListener('mouseleave', () => d.classList.remove('open'));
  });
});
