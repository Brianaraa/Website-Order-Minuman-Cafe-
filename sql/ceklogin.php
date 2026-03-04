<?php
session_start();
// menghubungkan dengan koneksi
$query = new mysqli('localhost', 'root', '', 'TUGAS3REVISI');
// menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

$pass = md5($password);
// menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($query, "select * from users where
username='$username' and password='$password'") or die(mysqli_error($query));
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);
if ($cek > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:../tugas_2_menu.php");
} else {
    header("location:../login.php?pesan=gagal");
}