<?php 
require 'konek.php';

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}
 
$menu = isset($_POST["menu"]) && !empty($_POST["menu"]) ? $_POST["menu"] : "Undefined";
$size = isset($_POST['size']) ? $_POST['size'] : 'Regular';
$sweetness = isset($_POST['sweet']) ? $_POST['sweet'] : 'Normal Sweet';
$temperature = isset($_POST['temperature']) ? $_POST['temperature'] : 'Ice';
$dairy = isset($_POST['dairy']) ? $_POST['dairy'] : 'None';
$toppings = isset($_POST["toppings"]) ? implode(",", $_POST["toppings"]) : "None";  // Gabungkan array menjadi string
$note = isset($_POST['note']) && $_POST['note'] !== '' ? htmlspecialchars($_POST['note']) : 'KOSONG'; 


$query = "INSERT INTO `orders` (`id`, `menu`, `size` , `sweetness`, `temperature`, `dairy`, `toppings`, `note`)
 VALUES (NULL, '$menu', '$size', '$sweetness', '$temperature', '$dairy', '$toppings', '$note')";

$hasil = mysqli_query($konek, $query);
 
// Control Handler
if ($hasil) {
    header("location: ../dashboard.php");
}else{
    header("location: ../tugas3Revisi/sql/tambahorder.php?status=gagal");
}

?>