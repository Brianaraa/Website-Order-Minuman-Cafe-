<?php
require 'sql/konek.php';

// Ambil id dari URL
$id = $_GET['id'];

// Query untuk mengambil data pesanan berdasarkan id
$query = mysqli_query($konek, "SELECT * FROM orders WHERE id = $id");
$data = mysqli_fetch_assoc($query);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT UR ORDER</title>
    <link rel="stylesheet" href="style/style.css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Quicksand:wght@300..700&display=swap');

        /* Tambahkan ini untuk memastikan halaman bisa discroll */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-y: auto;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0 auto;
            max-width: 2400px;
        }

        form {
            flex: 3;
            display: flex;
            flex-direction: row;
            width: 100%;
            /* Tentukan lebar untuk form agar tidak terlalu lebar */
            max-width: 2400px;
            /* Batasi lebar maksimal form */
            align-items: center;
        }

        @media (max-width: 2400px) {
            body {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- AWAL NAV -->
    <nav class="navbar navbar-expand-md bg-body-tertiary shadow-sm fixed-top">
        <div class="container-fluid">
            <h2>Prak web IF-D</h2>
            <a class="nav-link" href="">Dashboard</a>
            <a class="nav-link" href="">Login</a>
        </div>
    </nav>
    <!-- END NAV -->
     <br><br><br>
    <h1 id="judul">Here's your order </h1>
    <form method="post" action="sql/updateorder.php?id=<?php echo $id; ?>;">
        <div class="wrapper">
            <h2>Menu</h2>
            <div class="menu-group">
                <label for="menu">
                    <select name="menu" id="">
                        <option value="Americano" <?php echo ($data['menu'] == 'Americano') ? 'selected' : ''; ?>>Americano</option>
                        <option value="Hazelnut Latte" <?php echo ($data['menu'] == 'Hazelnut Latte') ? 'selected' : ''; ?>>Hazelnut Latte</option>
                        <option value="Vanilla Latte" <?php echo ($data['menu'] == 'Vanilla Latte') ? 'selected' : ''; ?>>Vanilla Latte</option>
                        <option value="Salted Caramel" <?php echo ($data['menu'] == 'Salted Caramel') ? 'selected' : ''; ?>>Salted Caramel</option>
                    </select>
                </label>
            </div>

            <!-- <h3 id="showmenu">Hot/Ice</h3> -->
            <hr class="custom-hr"><label id="menu-option">Hot/Ice</label>
            <div class="menu-group">
                <input type="radio" name="temperature" value="Hot" <?php echo ($data['temperature'] == 'Hot') ? 'checked' : ''; ?>>
                <label for="hot">Hot</label>
                <input type="radio" name="temperature" value="Ice" <?php echo ($data['temperature'] == 'Ice') ? 'checked' : ''; ?>>
                <label for="Ice">Ice</label>
            </div>


            <hr class="custom-hr"><label id="menu-option">Size</label>
            <div class="menu-group">
                <input type="radio" name="sizes" value="Regular" <?php echo ($data['size'] == 'Regular') ? 'checked' : ''; ?>>
                <label for="">regular</label>
                <input type="radio" name="sizes" value="Large" <?php echo ($data['size'] == 'Large') ? 'checked' : ''; ?>>
                <label for="">large</label>
            </div>

            <hr class="custom-hr"> <label id="menu-option">Sweetness Level</label>
            <div class="menu-group">
                <input type="radio" name="sweet" value="Normal" <?php echo ($data['sweetness'] == 'Normal') ? 'checked' : ''; ?>>
                <label for="">normal sugar</label>
                <input type="radio" name="sweet" value="Less Sugar" <?php echo ($data['sweetness'] == 'Less Sugar') ? 'checked' : ''; ?>>
                <label for="">less sugar</label>
            </div>

            <hr class="custom-hr"><label id="menu-option">dairy</label>
            <div class="menu-group">
                <input type="radio" name="milk" value="Milk" <?php echo ($data['dairy'] == 'Milk') ? 'checked' : ''; ?>>
                <label for="">milk</label>
                <input type="radio" name="milk" value="Oat Milk" <?php echo ($data['dairy'] == 'Oat Milk') ? 'checked' : ''; ?>>
                <label for="">oat milk</label>
                <input type="radio" name="milk" value="Almond Milk" <?php echo ($data['dairy'] == 'Almond Milk') ? 'checked' : ''; ?>>
                <label for="">almond milk</label>
            </div>

            <hr class="custom-hr"><label id="menu-option">toppings</label>
            <div class="menu-group">
                <?php
                $toppings = ['Caramel Sauce', 'Caramel Crumble', 'Choco Granola', 'Sea Salt Caramel'];
                $selected_toppings = explode(',', $data['toppings']);
                foreach ($toppings as $toppings) {
                    echo '<input type="checkbox" name="toppings[]" value="' . $toppings . '"' . (in_array($toppings, $selected_toppings) ? ' checked' : '') . '> ' . $toppings.' &nbsp';
                }
                ?>
            </div>

            <hr class="custom-hr"><label id="menu-option">Note</label>
            <div class="note">
                <!-- <input type="text" name="note" id="note" placeholder="Write your additional note here"> -->
                <textarea name="note" id="note"><?php echo $data['note']; ?></textarea>
            </div>
            <input type="submit" id="submit" value="Update">
        </div>

       

    </form>
    </script>

</body>

</html>