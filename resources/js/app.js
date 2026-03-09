import './bootstrap';

function createShapes() {
  const container = document.querySelector('.bg-shapes');
  if (!container) return;

  const palette = [
    'rgba(37, 99, 235, 0.6)',
    'rgba(16, 185, 129, 0.45)',
    'rgba(239, 68, 68, 0.5)',
    'rgba(168, 85, 247, 0.4)',
  ];

  const count = 12;
  for (let i = 0; i < count; i += 1) {
    const div = document.createElement('div');
    div.className = 'shape';
    const size = Math.floor(140 + Math.random() * 220);
    div.style.width = `${size}px`;
    div.style.height = `${size}px`;
    div.style.background = palette[i % palette.length];
    div.style.left = `${Math.random() * 110}%`;
    div.style.top = `${Math.random() * 110}%`;
    div.style.transform = `translate(-50%, -50%) scale(${0.8 + Math.random() * 0.5})`;
    div.style.animation = `float ${10 + Math.random() * 12}s ease-in-out infinite`;
    div.style.animationDelay = `${Math.random() * 5}s`;
    container.appendChild(div);
  }
}

function enableThemeToggle() {
  const button = document.getElementById('themeToggle');
  const root = document.documentElement;
  const stored = localStorage.getItem('kampus-theme');

  if (stored === 'dark') {
    root.setAttribute('data-theme', 'dark');
  }

  const updateIcon = () => {
    if (root.getAttribute('data-theme') === 'dark') {
      button.textContent = '☀️';
    } else {
      button.textContent = '🌙';
    }
  };

  updateIcon();

  button?.addEventListener('click', () => {
    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    localStorage.setItem('kampus-theme', next);
    updateIcon();
  });
}

function enableTableSearch() {
  const searchInput = document.getElementById('searchInput');
  const tableBody = document.getElementById('dataTable');

  if (!searchInput || !tableBody) return;

  searchInput.addEventListener('input', () => {
    const term = searchInput.value.trim().toLowerCase();
    const rows = Array.from(tableBody.querySelectorAll('tr'));

    rows.forEach((row) => {
      const text = row.textContent.trim().toLowerCase();
      row.style.display = text.includes(term) ? '' : 'none';
    });
  });
}

window.addEventListener('DOMContentLoaded', () => {
  createShapes();
  enableThemeToggle();
  enableTableSearch();
});

