import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { install } from '../../vendor/weblegko/ui/resources/js/ui.js';

Alpine.plugin(collapse);
window.Alpine = Alpine;
install(Alpine);
Alpine.start();

// Playground theme toggle (example only, not part of Weblegko UI).
const root = document.documentElement;
const toggle = document.getElementById('playground-theme-toggle');
toggle?.addEventListener('click', () => {
  const dark = root.classList.toggle('dark');
  localStorage.setItem('playground-theme', dark ? 'dark' : 'light');
});
