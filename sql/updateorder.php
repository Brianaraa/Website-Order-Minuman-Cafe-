<?php


session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

require 'konek.php';

$id = $_GET['id'];
$menu = $_POST['menu'];
$temperature = $_POST['temperature'];  
$size = $_POST['size'];  
$sweetness = $_POST['sweetness'];
$dairy = !empty($_POST['dairy']) ? $_POST['dairy'] : "None";   
$toppings = isset($_POST['toppings']) && !empty($_POST['toppings']) ? implode(',', $_POST['toppings']) : "None";  // Pastikan nama array benar
$note = isset($_POST['note']) && !empty($_POST['note']) ? $_POST['note'] : "None";

$query = "UPDATE orders SET menu='$menu', temperature='$temperature', size='$size', sweetness='$sweetness', dairy='$dairy', toppings='$toppings', note='$note' WHERE id=$id";

$hasil = mysqli_query($konek, $query);

if ($hasil) {
    header("Location: ../dashboard.php");
} else {
    echo "Update gagal.";
}
?>
