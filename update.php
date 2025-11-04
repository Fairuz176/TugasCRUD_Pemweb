<?php
include 'koneksi.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];

    $query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jenis_kelamin='$jk' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Update Mahasiswa</title></head>
<body>
    <h2>Update Mahasiswa</h2>
    <form method="POST">
        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= $data['nim'] ?>" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'checked' : '' ?>> Laki-laki
        <input type="radio" name="jenis_kelamin" value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'checked' : '' ?>> Perempuan<br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
