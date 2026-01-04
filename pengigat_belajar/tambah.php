<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengingat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Pengingat</h2>

<form method="post">
    Mata Pelajaran <br>
    <input type="text" name="subject"><br><br>

    Deskripsi <br>
    <textarea name="description"></textarea><br><br>

    Tanggal <br>
    <input type="date" name="date"><br><br>

    Jam <br>
    <input type="time" name="time"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO study_reminder 
    (subject, description, date, time, repeat_type, status)
    VALUES (
        '$_POST[subject]',
        '$_POST[description]',
        '$_POST[date]',
        '$_POST[time]',
        'None',
        'Pending'
    )");

    header("location:index.php");
}
?>

</body>
</html>
