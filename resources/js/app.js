// resources/js/app.js
import './bootstrap'; // Laravel bootstrap (includes axios, lodash, etc)
import { createApp } from 'vue';
import AppLayout from './components/layout/AppLayout.vue';
import axios from 'axios';

// ----- CSRF setup -----
// Grab CSRF token from meta tag
const token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Create Vue app
const app = createApp(AppLayout);

// Make axios available globally in Vue components
app.config.globalProperties.$axios = axios;

app.mount('#app');
