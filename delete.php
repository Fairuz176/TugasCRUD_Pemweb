<?php
include 'koneksi.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM mahasiswa WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Data berhasil dihapus.');
            window.location.href='index.php';
        </script>";
    } else {
        echo "Error: " . $conn->error;
        echo "<br><a href='index.php'>Kembali</a>";
    }

    $conn->close();
} else {
    echo "ID tidak valid.";
    echo "<br><a href='index.php'>Kembali</a>";
}
?>
