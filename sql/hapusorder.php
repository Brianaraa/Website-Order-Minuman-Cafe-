<?php
require 'konek.php';

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

$id = $_GET["id"];
    
$query = "DELETE FROM orders WHERE id = $id";

$hasil = mysqli_query($konek, $query);
 
// Control Handler
if ($hasil) {
    header("location: ../dashboard.php");
}else{
    echo "proses hapus gagal";
}
?>


