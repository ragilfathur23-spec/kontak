<?php
require 'koneksi.php';

function kembali($status) {
    header('Location: index.php?status=' . $status, true, 303);
    exit;
}

// Hanya menerima kiriman dari form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama  = $_POST['nama'] ?? '';
$nomor = $_POST['nomor_ponsel'] ?? '';
if (!is_string($nama) || !is_string($nomor)) {
    kembali('tidak_valid');
}

$nama  = trim($nama);
$nomor = str_replace(['-', ' '], '', trim($nomor)); // disimpan angka saja

// Validasi di server
if ($nama === '' || mb_strlen($nama) > 100 || !preg_match('/^08[0-9]{8,11}$/D', $nomor)) {
    kembali('tidak_valid');
}

try {
    $stmt = $pdo->prepare('INSERT INTO kontak (nama, nomor_ponsel) VALUES (?, ?)');
    $stmt->execute([$nama, $nomor]);
} catch (PDOException $e) {
    // 1062 = nomor sudah ada (kolom UNIQUE)
    if (($e->errorInfo[1] ?? null) === 1062) {
        kembali('duplikat');
    }
    error_log($e->getMessage());
    kembali('gagal');
}

kembali('tersimpan');