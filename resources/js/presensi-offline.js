const KUNCI = 'vokasi.antreanPresensi';

function bacaAntrean() {
    try {
        return JSON.parse(localStorage.getItem(KUNCI)) ?? [];
    } catch {
        return [];
    }
}

function simpanAntrean(antrean) {
    localStorage.setItem(KUNCI, JSON.stringify(antrean));
}

function buatUuid() {
    if (window.crypto?.randomUUID) {
        return crypto.randomUUID();
    }
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
        const r = (Math.random() * 16) | 0;
        return (c === 'x' ? r : (r & 0x3) | 0x8).toString(16);
    });
}

function ambilKehadiran(form) {
    const baris = {};
    for (const [nama, nilai] of new FormData(form)) {
        const cocok = nama.match(/^kehadiran\[(\d+)\]\[(\w+)\]$/);
        if (cocok) {
            baris[cocok[1]] ??= { client_uuid: buatUuid() };
            baris[cocok[1]][cocok[2]] = cocok[2] === 'pendaftaran_id' ? Number(nilai) : nilai;
        }
    }
    return Object.values(baris);
}

async function kirimAntrean(token) {
    let antrean = bacaAntrean();
    if (antrean.length === 0) {
        return null;
    }

    for (const item of [...antrean]) {
        let respons;
        try {
            respons = await fetch(item.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ kehadiran: item.kehadiran }),
            });
        } catch {
            return { jenis: 'offline', teks: `Tersimpan di perangkat (${antrean.length} antrean). Akan dikirim saat online.` };
        }

        if (respons.status === 419) {
            return { jenis: 'galat', teks: 'Sesi kedaluwarsa. Muat ulang halaman saat online; antrean tetap tersimpan.' };
        }

        antrean = antrean.filter((a) => a.id !== item.id);
        simpanAntrean(antrean);

        if (!respons.ok) {
            const isi = await respons.json().catch(() => ({}));
            return { jenis: 'galat', teks: `Ditolak server: ${isi.message ?? respons.status}` };
        }
    }

    return { jenis: 'sukses', teks: 'Tersinkronisasi ke server.' };
}

export function pasangPresensiOffline(form) {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const labelJaringan = form.querySelector('[data-status-jaringan]');
    const labelPesan = form.querySelector('[data-pesan-simpan]');

    const tampilkan = (pesan) => {
        if (!pesan) return;
        labelPesan.textContent = pesan.teks;
        labelPesan.className = {
            sukses: 'text-sm text-green-700',
            offline: 'text-sm text-amber-700',
            galat: 'text-sm text-red-700',
        }[pesan.jenis];
    };

    const perbaruiJaringan = () => {
        labelJaringan.textContent = navigator.onLine ? '● Online' : '● Offline: presensi disimpan di perangkat';
        labelJaringan.className = navigator.onLine ? 'text-sm text-green-700' : 'text-sm text-amber-700';
    };

    form.querySelector('[data-tandai-semua]')?.addEventListener('click', () => {
        form.querySelectorAll('select').forEach((s) => (s.value = 'hadir'));
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const antrean = bacaAntrean().filter((a) => a.url !== form.action);
        antrean.push({ id: buatUuid(), url: form.action, kehadiran: ambilKehadiran(form), waktu: Date.now() });
        simpanAntrean(antrean);
        tampilkan(await kirimAntrean(token));
    });

    window.addEventListener('online', async () => {
        perbaruiJaringan();
        tampilkan(await kirimAntrean(token));
    });
    window.addEventListener('offline', perbaruiJaringan);

    perbaruiJaringan();
    kirimAntrean(token).then(tampilkan);
}