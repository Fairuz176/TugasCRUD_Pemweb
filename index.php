<?php
include 'koneksi.php';

$search = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT * FROM mahasiswa";
if ($search != '') {
    $query .= " WHERE nama LIKE '%$search%'";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Speda</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Mahasiswa</a></li>
        </ul>
        <form class="d-flex" method="GET" action="index.php">
          <input class="form-control me-2" type="search" name="cari" placeholder="Cari mahasiswa..." value="<?= htmlspecialchars($search) ?>">
          <button class="btn btn-outline-light" type="submit">Cari</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h2>Daftar Mahasiswa</h2>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>NIM</th>
          <th>Nama</th>
          <th>Jenis Kelamin</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
if (mysqli_num_rows($result) > 0) {
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $no; ?></td>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
            <td>
                <a href="update.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm me-2">Update</a>
                <a href="delete.php?id=<?= $row['id']; ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Hapus <?= htmlspecialchars($row['nama']); ?>?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php
        $no++;
    }
} else {
    echo "<tr><td colspan='5'>Tidak ada data.</td></tr>";
}
?>

      </tbody>
    </table>
  </div>
</body>
</html>
