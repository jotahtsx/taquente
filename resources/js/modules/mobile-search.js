export function initMobileSearch() {
  const toggleBtn = document.getElementById('mobile-search-toggle');
  const bar = document.getElementById('mobile-search-bar');
  const input = document.getElementById('mobile-search-input');

  if (!toggleBtn || !bar || !input) return;

  const setOpen = (isOpen) => {
    bar.classList.toggle('hidden', !isOpen);
    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

    if (isOpen) {
      requestAnimationFrame(() => input.focus());
    }
  };

  toggleBtn.addEventListener('click', () => {
    const isCurrentlyHidden = bar.classList.contains('hidden');
    setOpen(isCurrentlyHidden);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !bar.classList.contains('hidden')) {
      setOpen(false);
      toggleBtn.focus();
    }
  });
}