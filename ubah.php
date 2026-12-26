<?php
require 'koneksi.php';

function arahkan($url) {
    header('Location: ' . $url, true, 303);
    exit;
}

// Hanya menerima kiriman dari form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    arahkan('index.php?status=gagal');
}

// Jika ada kesalahan, tetap di layar edit
$layarEdit = 'index.php?edit=' . $id . '&status=';

$nama  = $_POST['nama'] ?? '';
$nomor = $_POST['nomor_ponsel'] ?? '';
if (!is_string($nama) || !is_string($nomor)) {
    arahkan($layarEdit . 'tidak_valid');
}

$nama  = trim($nama);
$nomor = str_replace(['-', ' '], '', trim($nomor));

if ($nama === '' || mb_strlen($nama) > 100 || !preg_match('/^08[0-9]{8,11}$/D', $nomor)) {
    arahkan($layarEdit . 'tidak_valid');
}

try {
    // Pastikan kontaknya masih ada
    $cek = $pdo->prepare('SELECT id FROM kontak WHERE id = ?');
    $cek->execute([$id]);
    if (!$cek->fetch()) {
        arahkan('index.php?status=gagal');
    }

    $stmt = $pdo->prepare('UPDATE kontak SET nama = ?, nomor_ponsel = ? WHERE id = ?');
    $stmt->execute([$nama, $nomor, $id]);
} catch (PDOException $e) {
    // 1062 = nomor dipakai kontak lain
    if (($e->errorInfo[1] ?? null) === 1062) {
        arahkan($layarEdit . 'duplikat');
    }
    error_log($e->getMessage());
    arahkan($layarEdit . 'gagal');
}

arahkan('index.php?status=tersimpan');