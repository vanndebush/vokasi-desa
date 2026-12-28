import { pasangPresensiOffline } from './presensi-offline';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-presensi-offline]');
    if (form) {
        pasangPresensiOffline(form);
    }
});