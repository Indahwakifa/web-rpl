<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengingat Belajar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>📚 Pengingat Belajar</h2>
<a href="tambah.php">➕ Tambah Pengingat</a>
<br><br>

<table Border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Mata Pelajaran</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM study_reminder");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['subject'] ?></td>
    <td><?= $d['date'] ?></td>
    <td><?= $d['time'] ?></td>
    <td><?= $d['status'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id'] ?>">✏️ Edit</a> | 
        <a href="hapus.php?id=<?= $d['id'] ?>">🗑️ Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>
