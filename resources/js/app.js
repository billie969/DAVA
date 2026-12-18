/**
 * Sistem Informasi DAVA - Master JavaScript Entry Point
 * resources/js/app.js
 */

import './bootstrap';
import Alpine from 'alpinejs';

import { antemortemForm } from './components/antemortem';
import { postmortemForm } from './components/postmortem';
import { rekonsiliasiMatrix } from './components/rekonsiliasi';
import { loginDemo } from './components/loginDemo';

function loginPage() {
    return {
        showPassword: false,
        loading: false,
    };
}

// Daftarkan komponen ke Alpine.js
Alpine.data('antemortemForm', antemortemForm);
Alpine.data('postmortemForm', postmortemForm);
Alpine.data('rekonsiliasiMatrix', rekonsiliasiMatrix);
Alpine.data('loginDemo', loginDemo);
Alpine.data('loginPage', loginPage);

// Ekspos ke global window untuk kemudahan pengujian
window.Alpine = Alpine;
window.antemortemForm = antemortemForm;
window.postmortemForm = postmortemForm;
window.rekonsiliasiMatrix = rekonsiliasiMatrix;
window.loginDemo = loginDemo;
window.loginPage = loginPage;

// Jalankan Alpine.js
Alpine.start();
