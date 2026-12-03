// script.js - progressive enhancement.
// PHP already renders the whole catalog; JavaScript only improves it.

document.addEventListener('DOMContentLoaded', () => {
  const catalog   = document.querySelector('#catalog');
  const cards     = Array.from(catalog.querySelectorAll('article'));
  const counter   = document.querySelector('#counter');
  const noResults = document.querySelector('#no-results');
  const search    = document.querySelector('#search');
  const sortBtn   = document.querySelector('#sort-price');
  const themeBtn  = document.querySelector('#theme-toggle');

  // Show the controls that only work with JavaScript
  document.querySelectorAll('[data-js-only]').forEach((el) => {
    el.hidden = false;
  });

  // ---------- Counter + empty state ----------
  function updateCounter() {
    const visible = cards.filter((card) => !card.hidden).length;
    counter.textContent = `Showing ${visible} of ${cards.length} courses`;
    noResults.hidden = visible !== 0 || cards.length === 0;
  }

  // ---------- Live search by title ----------
  search.addEventListener('input', () => {
    const term = search.value.trim().toLowerCase();

    cards.forEach((card) => {
      const title = card.querySelector('h2').textContent.toLowerCase();
      card.hidden = !title.includes(term);
    });

    updateCounter();
  });

  // ---------- Sort by price (reorders the existing nodes) ----------
  let ascending = true;

  sortBtn.addEventListener('click', () => {
    const direction = ascending ? 1 : -1;

    cards.sort((a, b) => (Number(a.dataset.price) - Number(b.dataset.price)) * direction);
    catalog.append(...cards);

    ascending = !ascending;
    sortBtn.textContent = ascending ? 'Sort by price \u2191' : 'Sort by price \u2193';
  });

  // ---------- Dark mode (remembered in localStorage) ----------
  function applyTheme(dark) {
    document.body.classList.toggle('dark', dark);
    themeBtn.setAttribute('aria-pressed', String(dark));
    themeBtn.textContent = dark ? 'Light mode' : 'Dark mode';
  }

  let savedTheme = null;
  try {
    savedTheme = localStorage.getItem('theme');
  } catch (err) {
    // localStorage may be blocked: the page still works
  }
  applyTheme(savedTheme === 'dark');

  themeBtn.addEventListener('click', () => {
    const dark = !document.body.classList.contains('dark');
    applyTheme(dark);
    try {
      localStorage.setItem('theme', dark ? 'dark' : 'light');
    } catch (err) {
      // ignore
    }
  });

  // ---------- FAQ accordion ----------
  // Without JS the answers stay visible. With JS they start collapsed.
  document.querySelectorAll('.faq-question').forEach((button) => {
    const answer = document.getElementById(button.getAttribute('aria-controls'));

    button.setAttribute('aria-expanded', 'false');
    answer.hidden = true;

    button.addEventListener('click', () => {
      const isOpen = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!isOpen));
      answer.hidden = isOpen;
    });
  });
});
