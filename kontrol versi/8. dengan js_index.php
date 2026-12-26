<?php
require 'koneksi.php';

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Ambil semua kontak
$kontak = $pdo->query('SELECT id, nama, nomor_ponsel FROM kontak ORDER BY nama')->fetchAll();

// Kontak yang sedang diedit, dari index.php?edit=ID
$edit = null;
$idEdit = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
if ($idEdit) {
    $stmt = $pdo->prepare('SELECT id, nama, nomor_ponsel FROM kontak WHERE id = ?');
    $stmt->execute([$idEdit]);
    $edit = $stmt->fetch() ?: null;
}
// Pesan hasil proses, dari index.php?status=...
$daftarPesan = [
    'tersimpan'   => 'Kontak berhasil disimpan.',
    'duplikat'    => 'Nomor ponsel sudah terdaftar.',
    'tidak_valid' => 'Nama wajib diisi dan nomor harus diawali 08 (10-13 angka).',
    'gagal'       => 'Kontak gagal disimpan.',
    'terhapus'    => 'Kontak berhasil dihapus.',
    'gagal_hapus' => 'Kontak gagal dihapus.',
];
$status = $_GET['status'] ?? '';
$pesan = is_string($status) ? ($daftarPesan[$status] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak Tersimpan</title>
<link rel="stylesheet" href="style.css?v=2">
<script src="script.js?v=2" defer></script>
</head>

<body class="page">

<?php if (!$edit): ?>
    <!-- ========================================
         FITUR 1: BERANDA (DAFTAR KONTAK)
         ======================================== -->
    <section id="beranda" class="screen">
        <h1 class="screen__title">Kontak Tersimpan</h1>
        <?php if ($pesan): ?>
            <p class="screen__message" role="status"><?= e($pesan) ?></p>
        <?php endif; ?>
        <p class="screen__hint"><small>*Klik baris untuk edit atau hapus</small></p>

        <table class="table">
            <thead>
                <tr>
                    <th class="table__head">Nama</th>
                    <th class="table__head">Nomor Ponsel</th>
                    <th class="table__action"><button type="button" class="btn btn--add" aria-label="Tambah kontak">+</button></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($kontak as $k): ?>
                <tr class="table__row table__row--clickable" data-id="<?= e($k['id']) ?>">
                    <td class="table__cell"><a class="table__link" href="?edit=<?= e($k['id']) ?>"><?= e($k['nama']) ?></a></td>
                    <td class="table__cell"><a class="table__link" href="?edit=<?= e($k['id']) ?>"><?= e($k['nomor_ponsel']) ?></a></td>
                    <td class="table__action"></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$kontak): ?>
                <tr>
                    <td class="table__cell" colspan="2">Belum ada kontak.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

    <!-- ========================================
         FITUR 2: TAMBAH KONTAK
         ======================================== -->
    <section id="tambah" class="screen screen--overlay">
        <form class="modal" action="tambah.php" method="post">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table__head">Nama</th>
                        <th class="table__head">Nomor Ponsel</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table__row">
                        <td class="table__cell"><input class="input" type="text" name="nama" placeholder="Masukkan nama" aria-label="Nama" maxlength="100" required></td>
                        <td class="table__cell"><input class="input" type="tel" name="nomor_ponsel" placeholder="Nomor ponsel" aria-label="Nomor ponsel" pattern="08[0-9\-]{8,15}" maxlength="17" required></td>
                    </tr>
                </tbody>
            </table>

            <div class="actions">
                <button type="button" class="btn btn--back">&larr;</button>
                <button type="submit" class="btn btn--save">Simpan</button>
            </div>
        </form>
    </section>

<?php else: ?>
    <!-- ========================================
         FITUR 3: EDIT DAN HAPUS KONTAK
         ======================================== -->
    <section id="edit" class="screen">
        <h1 class="screen__title">Kontak Tersimpan</h1>
        <?php if ($pesan): ?>
            <p class="screen__message" role="status"><?= e($pesan) ?></p>
        <?php endif; ?>
        <p class="screen__hint"><small>*Klik baris untuk edit atau hapus</small></p>

        <form action="ubah.php" method="post">
            <input type="hidden" name="id" value="<?= e($edit['id']) ?>">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table__head">Nama</th>
                        <th class="table__head">Nomor Ponsel</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris yang sedang diedit -->
                    <tr class="table__row table__row--editing">
                        <td class="table__cell"><input class="input" type="text" name="nama" value="<?= e($edit['nama']) ?>" aria-label="Nama" maxlength="100" required></td>
                        <td class="table__cell"><input class="input" type="tel" name="nomor_ponsel" value="<?= e($edit['nomor_ponsel']) ?>" aria-label="Nomor ponsel" pattern="08[0-9\-]{8,15}" maxlength="17" required></td>
                    </tr>
                    <tr class="table__row table__row--actions">
                        <td class="table__cell"><a class="btn btn--back" href="index.php" aria-label="Kembali">&larr;</a></td>
                        <td class="table__cell table__cell--end">
                            <button type="submit" form="form-hapus" class="btn btn--delete" aria-label="Hapus kontak">&#128465;</button>
                            <button type="submit" class="btn btn--confirm" aria-label="Simpan perubahan">&#10003;</button>
                        </td>
                    </tr>
                    <!-- Baris kontak lainnya -->
                <?php foreach ($kontak as $k): ?>
                    <?php if ($k['id'] == $edit['id']) continue; ?>
                    <tr class="table__row" data-id="<?= e($k['id']) ?>">
                        <td class="table__cell"><?= e($k['nama']) ?></td>
                        <td class="table__cell"><?= e($k['nomor_ponsel']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </form>

        <form id="form-hapus" action="hapus.php" method="post">
            <input type="hidden" name="id" value="<?= e($edit['id']) ?>">
        </form>
    </section>
<?php endif; ?>

</body>

</html>