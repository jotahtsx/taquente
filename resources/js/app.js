import { initThemeToggle } from './modules/theme';
import { initMobileSearch } from './modules/mobile-search';

document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();
  initMobileSearch();
});