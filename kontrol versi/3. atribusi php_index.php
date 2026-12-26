<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak Tersimpan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="page">

    <!-- ========================================
         FITUR 1: BERANDA (DAFTAR KONTAK)
         ======================================== -->
    <section id="beranda" class="screen">
        <h1 class="screen__title">Kontak Tersimpan</h1>
        <p class="screen__hint"><small>*Klik baris untuk edit atau hapus</small></p>

        <table class="table">
            <thead>
                <tr>
                    <th class="table__head">Nama</th>
                    <th class="table__head">Nomor Ponsel</th>
                    <th class="table__action"><button type="button" class="btn btn--add"
                            aria-label="Tambah kontak">+</button></th>
                </tr>
            </thead>
            <tbody>
                <tr class="table__row table__row--clickable" data-id="1">
                    <td class="table__cell">n-1 nama</td>
                    <td class="table__cell">08xx-xxxx-xxxx</td>
                    <td class="table__action"></td>
                </tr>
            </tbody>
        </table>
    </section>

    <hr class="divider">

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
                        <td class="table__cell"><input class="input" type="text" name="nama" placeholder="Masukkan nama"
                                aria-label="Nama" maxlength="100" required></td>
                        <td class="table__cell"><input class="input" type="tel" name="nomor_ponsel"
                                placeholder="Nomor ponsel" aria-label="Nomor ponsel" pattern="08[0-9\-]{8,15}"
                                maxlength="17" required></td>
                    </tr>
                </tbody>
            </table>

            <div class="actions">
                <button type="button" class="btn btn--back">&larr;</button>
                <button type="submit" class="btn btn--save">Simpan</button>
            </div>
        </form>
    </section>

    <hr class="divider">

    <!-- ========================================
         FITUR 3: EDIT DAN HAPUS KONTAK
         ======================================== -->
    <section id="edit" class="screen">
        <p class="screen__hint"><small>*Klik baris untuk edit atau hapus</small></p>

        <form action="ubah.php" method="post">
            <input type="hidden" name="id" value="">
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
                        <td class="table__cell"><input class="input" type="text" name="nama" placeholder="Masukkan nama"
                                aria-label="Nama" maxlength="100" required></td>
                        <td class="table__cell"><input class="input" type="tel" name="nomor_ponsel"
                                placeholder="Nomor ponsel" aria-label="Nomor ponsel" pattern="08[0-9\-]{8,15}"
                                maxlength="17" required></td>
                    </tr>
                    <tr class="table__row table__row--actions">
                        <td class="table__cell"><button type="button" class="btn btn--back">&larr;</button></td>
                        <td class="table__cell table__cell--end">
                            <button type="submit" form="form-hapus" class="btn btn--delete"
                                aria-label="Hapus kontak">&#128465;</button>
                            <button type="submit" class="btn btn--confirm"
                                aria-label="Simpan perubahan">&#10003;</button>
                        </td>
                    </tr>
                    <!-- Baris kontak lainnya -->
                    <tr class="table__row table__row--clickable" data-id="2">
                        <td class="table__cell">n-1 nama</td>
                        <td class="table__cell">08xx-xxxx-xxxx</td>
                    </tr>
                </tbody>
            </table>
        </form>

        <form id="form-hapus" action="hapus.php" method="post">
            <input type="hidden" name="id" value="">
        </form>
    </section>

</body>

</html>