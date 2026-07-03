<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resepsionis</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #e5e5e5;
  }

  .menu-toggle {
    position: fixed;
    top: 15px;
    left: 15px;
    font-size: 24px;
    color: #2c3e50;
    cursor: pointer;
    z-index: 1100;
  }

  .sidebar {
    position: fixed;
    left: -250px;
    top: 0;
    width: 250px;
    height: 100%;
    background: #2c3e50;
    color: white;
    transition: left 0.3s ease;
    z-index: 1000;
    overflow-y: auto;
  }

  .sidebar.active {
    left: 0;
  }

  .sidebar h2 {
    text-align: center;
    padding: 20px 0;
    background: #1a252f;
    margin: 0;
    font-size: 22px;
  }

  .sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .sidebar ul li {
    border-bottom: 1px solid #34495e;
  }

  .sidebar ul li a {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
    transition: background 0.3s;
  }

  .sidebar ul li a i {
    margin-right: 12px;
    min-width: 20px;
    text-align: center;
  }

  .sidebar ul li:hover {
    background: #3b5365;
  }

  .content {
    padding: 2rem;
    margin-left: 0;
    transition: margin-left 0.3s ease;
  }

  .sidebar.active ~ .content {
    margin-left: 250px;
  }

  .card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 2px 8px 16px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
  }

  .card h1 {
    margin: 0 0 10px;
    font-size: 28px;
    color: #2c3e50;
  }

  .card h2 {
    margin: 0;
    font-size: 20px;
    color: #555;
  }

  @media (max-width: 768px) {
    .sidebar {
      width: 200px;
    }

    .sidebar.active ~ .content {
      margin-left: 200px;
    }

    .card {
      padding: 20px;
    }
  }
</style>
</head>
<body>

  <div class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
  </div>

  <div class="sidebar" id="sidebar">
    <h2>Menu</h2>
    <ul>
      <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="../tamu/tamu.php"><i class="fas fa-users"></i> Tamu</a></li>
      <li><a href="t_admin.php"><i class="fas fa-users"></i> Admin</a></li>
      <li><a href="../tamu/rekap_kehadiran.php"><i class="fas fa-user-check"></i> Kehadiran</a></li>
      <li><a href="../laporan/laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
      <li><a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <div class="content">
  <div class="card">
    <h1>
      Selamat Datang 
      <a href="profil_admin.php?username=<?= urlencode($username) ?>" style="text-decoration: none;"> <?= htmlspecialchars($username) ?></a></h1>
    <h2>SMKN 71 JAKARTA</h2>
  </div>
</div>

  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("active");
    }
  </script>

</body>
</html>