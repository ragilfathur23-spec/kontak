<?php
require 'koneksi.php';

function arahkan($url) {
    header('Location: ' . $url, true, 303);
    exit;
}

// Hanya POST, agar data tidak terhapus hanya karena sebuah tautan dibuka
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    arahkan('index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    arahkan('index.php?status=gagal_hapus');
}

try {
    $stmt = $pdo->prepare('DELETE FROM kontak WHERE id = ?');
    $stmt->execute([$id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    arahkan('index.php?status=gagal_hapus');
}

// rowCount 0 berarti kontak sudah tidak ada
arahkan('index.php?status=' . ($stmt->rowCount() > 0 ? 'terhapus' : 'gagal_hapus'));