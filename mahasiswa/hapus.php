<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}

$nim = trim($_POST['nim'] ?? '');
if ($nim === '') {
    http_response_code(400);
    exit('NIM tidak valid.');
}

$stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE nim = :nim');
$stmt->execute(['nim' => $nim]);

header('Location: index.php?status=hapus');
exit;
