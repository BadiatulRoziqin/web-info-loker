import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const csrfTokenElement = document.head.querySelector('meta[name="csrf-token"]');

if (csrfTokenElement) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfTokenElement.content;
}
