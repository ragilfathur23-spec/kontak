// ========================================
// FITUR 1: BERANDA (klik seluruh baris)
// ========================================
document.querySelectorAll('#beranda .table__row--clickable').forEach((baris) => {
    baris.addEventListener('click', (event) => {
        if (event.target.closest('a')) return; // tautan sudah bekerja sendiri
        location.href = 'index.php?edit=' + encodeURIComponent(baris.dataset.id);
    });
});

// ========================================
// FITUR 2: TAMBAH KONTAK (modal)
// ========================================
const modal = document.querySelector('#tambah');

if (modal) {
    const form = modal.querySelector('form');
    const tombolTambah = document.querySelector('.btn--add');

    modal.classList.add('screen--modal');
    modal.hidden = true;

    const tutup = () => {
        modal.hidden = true;
        form.reset();
        tombolTambah.focus();
    };

    tombolTambah.addEventListener('click', () => {
        modal.hidden = false;
        form.elements.nama.focus();
    });

    modal.querySelector('.btn--back').addEventListener('click', tutup);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) tutup();
    });
}

// ========================================
// FITUR 3: KONFIRMASI HAPUS
// ========================================
const formHapus = document.querySelector('#form-hapus');

if (formHapus) {
    formHapus.addEventListener('submit', (event) => {
        const nama = document.querySelector('#edit input[name="nama"]').defaultValue;
        if (!confirm(`Hapus kontak ${nama}?`)) event.preventDefault();
    });
}

// ========================================
// PESAN HASIL PROSES (alert)
// ========================================
const pesan = document.querySelector('.screen__message');

if (pesan) {
    const teks = pesan.textContent.trim();
    pesan.remove();

    // Buang ?status= agar pesan tidak muncul lagi saat dimuat ulang
    const url = new URL(location.href);
    url.searchParams.delete('status');
    history.replaceState(null, '', url);

    setTimeout(() => alert(teks), 50);
}