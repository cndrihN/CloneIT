// Small interactions for the independently branded CloneIT experience.
document.addEventListener('DOMContentLoaded', () => {
  const menu = document.querySelector('.menu-toggle');
  menu?.addEventListener('click', () => {
    const open = document.body.classList.contains('menu-open');
    menu.setAttribute('aria-expanded', String(open));
  });
});
