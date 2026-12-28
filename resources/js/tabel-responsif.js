export function pasangLabelTabel() {
    document.querySelectorAll('table.tabel').forEach((tabel) => {
        const judul = [...tabel.querySelectorAll('thead th')].map((th) => th.textContent.trim());
        tabel.querySelectorAll('tbody tr').forEach((baris) => {
            [...baris.children].forEach((sel, i) => {
                if (sel.tagName === 'TD' && !sel.hasAttribute('colspan')) {
                    sel.dataset.label = judul[i] ?? '';
                }
            });
        });
    });
}