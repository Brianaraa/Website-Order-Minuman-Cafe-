<?php
// Include database connection
require 'sql/konek.php';

if (!$konek) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil id dari URL, dan pastikan hanya angka
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_query($konek, "SELECT * FROM orders WHERE id = $id");

// Cek apakah query berhasil dijalankan
if (!$query) {
    die("Error dalam query: " . mysqli_error($konek));  // Menampilkan pesan error jika query gagal
}

// Cek apakah data ditemukan
$data = mysqli_fetch_assoc($query);
if ($data) {
    $menu = $data['menu'];
    $temperature = $data['temperature'];
    $size = $data['size'];
    $sweetness = $data['sweetness'];
    $milk = $data['dairy'];
    $toppings = explode(",", $data['toppings']);
    $note = $data['note'];

    // Hardcode harga menu dan pajak
    $menu_prices = [
        'Americano' => ['price' => 12000, 'tax' => 0.1],
        'Mochaccino' => ['price' => 15000, 'tax' => 0.1],
        'Hazelnut Latte' => ['price' => 20000, 'tax' => 0.15],
        'Vanilla Latte' => ['price' => 17000, 'tax' => 0.15],
        'Salted Caramel' => ['price' => 18000, 'tax' => 0.15],
    ];

    // Inisialisasi harga dan pajak berdasarkan menu yang dipesan
    $default = isset($menu_prices[$menu]) ? $menu_prices[$menu]['price'] : 0;
    $tax = isset($menu_prices[$menu]) ? $menu_prices[$menu]['tax'] : 0;

    // Hitung harga berdasarkan ukuran
    $pricesize = ($size == 'Large') ? 5000 : 0;

    // Hitung harga susu
    switch ($milk) {
        case 'Milk':
            $pricedairy = 5000;
            break;
        case 'Oat Milk':
            $pricedairy = 6000;
            break;
        case 'Almond Milk':
            $pricedairy = 7000;
            break;
        default:
            $pricedairy = 0;
            break;
    }

    // Hitung toppings
    $toppingsprice = 0;
    if (!empty($toppings)) {
        $toppings_prices = [
            'Caramel Sauce' => 3000,
            'Caramel Crumble' => 3000,
            'Choco Granola' => 4000,
            'Sea Salt Caramel' => 5000,
        ];
        foreach ($toppings as $item) {
            $toppingsprice += isset($toppings_prices[$item]) ? $toppings_prices[$item] : 0;
        }
    }

    // Hitung total harga
    $totalPrice = $default + $pricesize + $pricedairy + $toppingsprice;
    $tax2 = round($totalPrice * $tax, 2);
    $totalPriceTax = $totalPrice + $tax2;
} else {
    echo "Data order tidak ditemukan atau ID tidak valid.";
    $menu = $temperature = $size = $sweetness = $milk = $note = "Not Found";
    $default = $tax = $tax2 = $pricesize = $pricedairy = $toppingsprice = $totalPriceTax = 0;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Order</title>
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <!-- AWAL NAV -->
  <nav class="navbar navbar-expand-md bg-body-tertiary shadow-sm fixed-top">
    <div class="container-fluid">
      <h2>Prak web IF-D</h2>
      <a class="nav-link" href="dashboard.php">Dashboard</a>
      <a class="nav-link" href="">Login</a>
    </div>
  </nav>
  <!-- END NAV -->
  <br><br><br>
    <div class="wrapper">
        <p style="text-align: center; font-size:25px; color:#b27673;">YOUR ORDER</p>
        <table class="table table-striped table-bordered">
            <tr>
                <td>Menu </td>
                <td><?= $menu ?></td>
            </tr>
            <tr>
                <td>Hot/Ice</td>
                <td><?= $temperature ?></td>
            </tr>
            <tr>
                <td>Size </td>
                <td><?= $size ?></td>
            </tr>
            <tr>
                <td>Sweetness Level </td>
                <td><?= $sweetness ?></td>
            </tr>
            <tr>
                <td>dairy </td>
                <td><?= empty($milk) ? "-" : $milk ?></td>
            </tr>
            <tr>
                <td>toppings</td>
                <td>
                    <?= !empty($toppings) ? implode(", ", $toppings) : "-" ?>
                </td>
            </tr>
            <tr>
                <td>Tax</td>
                <td><?= number_format($tax * 100, 0) ?>%</td>
            </tr>
            <tr>
                <td>Note</td>
                <td><?= $note ?></td>
            </tr>
            <tr>
                <td>Total Price</td>
                <td>
                    <p style="word-spacing: 15.5px;">
                        Default &nbsp;<?= "Rp" . number_format($default) ?>
                        <br>Tax &nbsp;&nbsp;<?= "Rp" . number_format($tax2) ?>
                        <br>Size &nbsp;&nbsp;<?= "Rp" . number_format($pricesize) ?>
                        <br>dairy &nbsp;&nbsp;<?= "Rp" . number_format($pricedairy) ?>
                        <br>toppings&nbsp; <?= "Rp" . number_format($toppingsprice) ?>
                        <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= "Rp" . number_format($totalPriceTax, 0) ?>
                    </p>
                </td>
            </tr>
        </table>
        <div style="text-align: center; margin: 0 auto; border: 1px solid black; padding: 5px; width: 170px; border-radius:20px; display:block;">
            <a type="button" href="dashboard.php" style="display: inline-block; color:#b27673; text-decoration:none;">Back to Dashboard!</a>
        </div>
    </div>
</body>

</html>