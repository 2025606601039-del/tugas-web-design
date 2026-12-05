// Interaksi navigasi dan tema RuangBaca
const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');
if (menuToggle && mainNav) {
  menuToggle.addEventListener('click', () => {
    const opened = mainNav.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(opened));
    menuToggle.textContent = opened ? '×' : '☰';
  });
}
const themeToggle = document.getElementById('themeToggle');
const savedTheme = localStorage.getItem('ruangbaca-theme');
if (savedTheme === 'dark') document.body.classList.add('dark');
if (themeToggle) {
  themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    localStorage.setItem('ruangbaca-theme', document.body.classList.contains('dark') ? 'dark' : 'light');
  });
}
