import './bootstrap';

import Alpine from 'alpinejs';
import { initSiminvAnimations } from './animations';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initSiminvAnimations();
});
