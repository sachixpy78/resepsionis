<?php
session_start();
include '../koneksi.php';

// Ambil ID admin yang sedang login dari sesi
$admin_id = $_SESSION['admin_id'];

// Batas data per halaman
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Cek koneksi database
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data admin, kecuali yang sedang login
$result = mysqli_query($conn, "SELECT * FROM admin WHERE id != $admin_id LIMIT $start, $limit");
if (!$result) {
  die("Gagal ambil data admin: " . mysqli_error($conn));
}

// Hitung total data (tanpa admin login)
$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM admin WHERE id != $admin_id");
if (!$total_result) {
  die("Gagal hitung data: " . mysqli_error($conn));
}
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #fff, #3498db);
      padding: 30px;
      font-family: Arial, sans-serif;
    }
    .table-container {
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    table thead {
      background: #007bff;
      color: white;
    }
    .pagination .page-item.active .page-link {
      background-color: #007bff;
      border-color: #007bff;
    }
  </style>
</head>
<body>

<div class="container table-container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Data Admin</h4>
    <div>
      <a href="create.php" class="btn btn-success me-2">+ Tambah Admin</a>
      <a href="dashboard.php" class="btn btn-danger">kembali</a>
    </div>
    
  </div>

 <table class="table">
  <thead>
    <tr>
      <th>No</th>
      <th>Username</th>
      <th>Email</th>
      <th>Level</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
   
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) :
    ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['level'] ?></td>
     <td>

  
  <?php if ($row['level'] == 'on') : ?>
    <a href='toggle.php?id=<?= $row['id'] ?>&level=off' class='btn btn-sm btn-outline-secondary'>Nonaktifkan</a>
  <?php else: ?>
    <a href='toggle.php?id=<?= $row['id'] ?>&level=on' class='btn btn-sm btn-outline-success'>Aktifkan</a>
  <?php endif; ?>
</td>

      </tr>
    <?php endwhile; ?>
  </tbody>
</table>


  <!-- Pagination -->
  <nav>
    <ul class="pagination justify-content-center">
      <?php if ($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?= $page - 1 ?>">&laquo;</a>
        </li>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_page; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>

      <?php if ($page < $total_page): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?= $page + 1 ?>">&raquo;</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

<script>
// Hapus admin otomatis yang level-nya kosong (optional & demo only)
setTimeout(() => {
  fetch('delate_oto.php')
    .then(response => response.text())
    .then(data => {
      console.log("Respon dari delate_oto.php:", data);
      if (data.includes("berhasil")) {
        location.reload();
      }
    })
    .catch(error => console.error("Gagal auto-delete:", error));
}, 10000); // 10 detik
</script>

</body>
</html>