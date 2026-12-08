<?php
require_once '../config/database.php';

$nim = trim($_GET['nim'] ?? '');

$stmt = $pdo->prepare(
    'SELECT nim, nama, email, angkatan, id_prodi
     FROM mahasiswa WHERE nim = :nim'
);
$stmt->execute(['nim' => $nim]);
$mahasiswa = $stmt->fetch();

if (!$mahasiswa) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}
$prodiList = $pdo->query("SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $id_prodi = $_POST['id_prodi'] ?? '';

    $update = $pdo->prepare("UPDATE mahasiswa SET nama = ?, email = ?, angkatan = ?, id_prodi = ? WHERE nim = ?");
    $update->execute([$nama, $email, $angkatan, $id_prodi, $nim]);
    header("Location: index.php?status=ubah");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1>Edit Mahasiswa</h1>
    <form method="POST">
        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['nama']) ?>" required><br><br>
        <label>Email</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($mahasiswa['email']) ?>" required><br><br>
        <label>Angkatan</label><br>
        <input type="text" name="angkatan" value="<?= htmlspecialchars($mahasiswa['angkatan']) ?>" required><br><br>
        <label>Prodi</label><br>
        <select name="id_prodi" required>
            <?php foreach ($prodiList as $p): ?>
                <option value="<?= $p['id_prodi'] ?>" <?= $p['id_prodi'] == $mahasiswa['id_prodi'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama_prodi']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>

</html>