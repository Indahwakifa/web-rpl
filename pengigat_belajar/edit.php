<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM study_reminder WHERE id=$id");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengingat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Pengingat</h2>

<form method="post">
    Mata Pelajaran <br>
    <input type="text" name="subject" value="<?= $d['subject'] ?>"><br><br>

    Deskripsi <br>
    <textarea name="description"><?= $d['description'] ?></textarea><br><br>

    Status <br>
    <select name="status">
        <option>Pending</option>
        <option>Completed</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE study_reminder SET
        subject='$_POST[subject]',
        description='$_POST[description]',
        status='$_POST[status]'
        WHERE id=$id");

    header("location:index.php");
}
?>

</body>
</html>
