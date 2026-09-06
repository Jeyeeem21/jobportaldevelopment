import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.css';

import Choices from 'choices.js';
import 'choices.js/public/assets/styles/choices.min.css';

import './job-skills';

window.Choices = Choices;

window.TomSelect = TomSelect;

window.Alpine = Alpine;

Alpine.plugin(collapse);
Alpine.start();