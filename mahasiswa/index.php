<?php
require_once '../config/database.php';

$messages = [
    'tambah' => 'Data mahasiswa berhasil ditambahkan.',
    'ubah'   => 'Data mahasiswa berhasil diperbarui.',
    'hapus'  => 'Data mahasiswa berhasil dihapus.',
];


function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT
    m.nim, m.nama, m.email, m.angkatan,
    p.kode_prodi, p.nama_prodi
    FROM mahasiswa AS m
    JOIN prodi AS p ON m.id_prodi = p.id_prodi
    ORDER BY m.nim";
$stmt = $pdo->query($sql);
$mahasiswa = $stmt->fetchAll();
?>
<?php
$status = $_GET['status'] ?? '';
if (isset($messages[$status])) {
    echo '<p class="alert success">' . e($messages[$status]) . '</p>';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <p><a href="tambah.php">+ Tambah Mahasiswa</a></p>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Prodi</th>
            <th>Aksi
            <th>
        </tr>

        <?php foreach ($mahasiswa as $m): ?>
            <td><?= e($m['nim']) ?></td>
            <td><?= e($m['nama']) ?></td>
            <td><?= e($m['email']) ?></td>
            <td><?= e($m['nama_prodi']) ?></td>
            <td>
                <a href="edit.php?nim=<?= urlencode($m['nim']) ?>">Edit</a> |
                <form method="POST" action="hapus.php" style="display:inline" onsubmit="return confirm('Yakin mau hapus?')">
                    <input type="hidden" name="nim" value="<?= htmlspecialchars($m['nim']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>