<?php
// Latihan 2: halaman penerima POST
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Dikirim</h2>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
    <p>Tidak ada data. Silakan isi <a href="form_input.php">form</a> terlebih dahulu.</p>
<?php else: ?>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= h($_POST["nama"] ?? "") ?></td></tr>
    <tr><td>Email</td><td><?= h($_POST["email"] ?? "") ?></td></tr>
    <tr><td>Tanggal Lahir</td><td><?= h($_POST["tgl_lahir"] ?? "") ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= h($_POST["jenis_kelamin"] ?? "") ?></td></tr>
    <tr><td>Agama</td><td><?= h($_POST["agama"] ?? "") ?></td></tr>
    <tr><td>Hobi</td><td><?= h(implode(", ", $_POST["hobi"] ?? [])) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br(h($_POST["alamat"] ?? "")) ?></td></tr>
</table>
<?php endif; ?>
</body>
</html>
