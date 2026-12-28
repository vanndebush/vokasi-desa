import { pasangPresensiOffline } from './presensi-offline';
import { pasangLabelTabel } from './tabel-responsif';

document.addEventListener('DOMContentLoaded', () => {
    pasangLabelTabel();

    const form = document.querySelector('[data-presensi-offline]');
    if (form) {
        pasangPresensiOffline(form);
    }
});