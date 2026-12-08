<?php
require_once '../config/database.php';

$nim      = trim($_POST['nim'] ?? '');
$nama     = trim($_POST['nama'] ?? '');
$email    = trim($_POST['email'] ?? '');
$angkatan = trim($_POST['angkatan'] ?? '');
$idProdi  = trim($_POST['id_prodi'] ?? '');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($nim === '') {
        $errors[] = 'NIM wajib diisi.';
    }
    if ($nama === '' || mb_strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (!filter_var($angkatan, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 2000, 'max_range' => 2100]
    ])) {
        $errors[] = 'Angkatan tidak valid.';
    }
    if (!ctype_digit((string) $idProdi)) {
        $errors[] = 'Program studi tidak valid.';
    }

    if (!$errors) {
        $sql = "INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi) VALUES (:nim, :nama, :email, :angkatan, :id_prodi)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nim' => $nim,
                'nama' => $nama,
                'email' => $email,
                'angkatan' => $angkatan,
                'id_prodi' => $idProdi,
            ]);
            header('Location: index.php?status=tambah');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'NIM atau email sudah digunakan.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Data gagal disimpan.';
            }
        }
    }
}

$prodiList = $pdo->query("SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1>Tambah Mahasiswa</h1>

    <?php if ($errors): ?>
        <ul style="color:red">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <label>NIM</label><br>
        <input type="text" name="nim" value="<?= htmlspecialchars($nim) ?>" required><br><br>
        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required><br><br>
        <label>Email</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br><br>
        <label>Angkatan</label><br>
        <input type="number" name="angkatan" value="<?= htmlspecialchars($angkatan) ?>" required><br><br>
        <label>Prodi</label><br>
        <select name="id_prodi" required>
            <option value="">-- Pilih Prodi --</option>
            <?php foreach ($prodiList as $p): ?>
                <option value="<?= $p['id_prodi'] ?>" <?= $p['id_prodi'] == $idProdi ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama_prodi']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>

</html>