import Alpine from 'alpinejs';
import navigasiPemilik from './navigasi-pemilik';

window.Alpine = Alpine;

Alpine.data('navigasiPemilik', navigasiPemilik);
Alpine.start();

const ringkasanValidasi = document.querySelector('[data-ringkasan-validasi]');

if (ringkasanValidasi) {
    const namaKolom = JSON.parse(ringkasanValidasi.dataset.kolomSalah).map((key) => {
        const [nama, ...bagian] = key.split('.');

        return nama + bagian.map((bagianNama) => `[${bagianNama}]`).join('');
    });
    const kolomPertama = Array.from(document.querySelectorAll('main input, main select, main textarea, main button'))
        .find((kolom) => !kolom.disabled && kolom.type !== 'hidden' && kolom.getClientRects().length
            && (namaKolom.includes(kolom.name) || namaKolom.some((nama) => kolom.name.endsWith('[]')
                && (nama === kolom.name.slice(0, -2) || nama.startsWith(kolom.name.slice(0, -1))))));

    if (kolomPertama) {
        kolomPertama.setAttribute('aria-invalid', 'true');
    }

    const fokus = kolomPertama ?? ringkasanValidasi;
    fokus.focus({ preventScroll: true });
    fokus.scrollIntoView({ block: 'center' });
}
