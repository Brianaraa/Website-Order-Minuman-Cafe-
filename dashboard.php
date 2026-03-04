


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous" />
    <link rel="stylesheet" href="style_css/dashboardstyle.css"> 
</head>



<body>
  
   <nav class="navbar navbar-expand-md bg-body-tertiary shadow-sm fixed-top">
    <div class="container-fluid">
      <h2>IF-D 123230195</h2>
      <a class="nav-link" href="">Dashboard</a>
      <a class="nav-link" href="">Nara Gantenk</a>
    </div>
  </nav>
   <br><br><br>
  <h3>All Orders</h3>

  <table class="table table-striped table-bordered">
    <tr>
      <th>ID</th>
      <th>Menu</th>
      <th>Size</th>
      <th>Temperature</th>
      <th>Sweetness</th>
      <th>Diary</th>
      <th>Topping</th>
      <th>Note</th>
      <th>Action</th>
    </tr>
    <?php
    require 'sql/konek.php';
    $query = mysqli_query($konek, "SELECT * from orders");

    session_start();
    if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

    while ($data = mysqli_fetch_array($query)) { ?>
      <tr>
        <td> <?php echo $data['id']; ?></td>
        <td> <?php echo $data['menu']; ?></td>
        <td> <?php echo $data['size']; ?></td>
        <td> <?php echo $data['temperature']; ?></td>
        <td> <?php echo $data['sweetness']; ?></td>
        <td> <?php echo $data['dairy']; ?></td>
        <td> <?php echo $data['toppings']; ?></td>
        <td> <?php echo !empty($data['note']) ? $data['note'] : "None"; ?></td>
        <td>
          <a href="result_tugas2.php?id=<?php echo $data['id']; ?>" class="btn btn-primary">
            <i class="bi bi-eye"></i>
          </a>
          <a href="editorder.php?id=<?php echo $data['id']; ?>" class="btn btn-primary">
            <i class="bi bi-pencil"></i>
          </a>
          <a href="sql/hapusorder.php?id=<?php echo $data['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
            <i class="bi bi-trash3"></i>
          </a>
        </td>
      </tr>
    <?php } ?>
  </table>
  <a href="tugas_2_menu.php" class="btn btn-success">Add</a>
</body>

</html>