<?php
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $hapus = mysqli_query($conn, "DELETE FROM admin WHERE id_admin = '$id'");
    
    if ($hapus) {
        echo "<script>alert('Admin berhasil dihapus'); window.location.href='nama_file_ini.php';</script>";
    } else {
        echo "Gagal hapus admin.";
    }
}
?>