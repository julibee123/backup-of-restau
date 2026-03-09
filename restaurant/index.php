<?php
include "db_conn.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    .tablecontainer {
      max-height: 500px;
      height: 500px;
      overflow-y: auto;
      margin-bottom: 100px;
      border: 1px solid #dee2e6;
    }

    .tablecontainer thead {
      position: sticky;
      top: 0;
    }
  </style>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title>PHP CRUD Application</title>
</head>

<body>
  <nav class="navbar navbar-light justify-content-center fs-3 mb-5" style="background-color: #00ff5573;">
    Potato Corner CRUD Application
  </nav>

  <div class="container">
    <?php
    if (isset($_GET["msg"])) {
      $msg = $_GET["msg"];
      echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
      ' . $msg . '
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>

    <!-- Menus -->
    <a href="add-menu.php" class="btn btn-dark mb-3">Add New Menu</a>
    <div class="tablecontainer">
      <table class="table table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Menu Name</th>
            <th scope="col">Date Created</th>
            <th scope="col">Date Updated</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM `menus`";
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
              <td><?php echo $row["ID"] ?></td>
              <td><?php echo $row["Name"] ?></td>
              <td><?php echo $row["DateCreated"] ?></td>
              <td><?php echo $row["DateUpdated"] ?></td>

              <td>
                <a href="edit-menu.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i
                    class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                <a href="delete-menu.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i
                    class="fa-solid fa-trash fs-5"></i></a>
              </td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
    </div>
    <hr>
    <!-- Products -->
    <a href="add-product.php" class="btn btn-dark mb-3">Add New Product</a>
    <div class="tablecontainer">
      <table class="table table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Product Name</th>
            <th scope="col">Price</th>
            <th scope="col">Image</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM `products`";
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr class="align-middle">
              <td><?php echo $row["ID"] ?></td>
              <td><?php echo $row["Name"] ?></td>
              <td><?php echo $row["Price"] . " PHP" ?></td>
              <td>
                <img src="<?php echo $row["imagePath"] ?>" class="w-25">
              </td>

              <td>
                <a href="edit-product.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i
                    class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                <a href="delete-product.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i
                    class="fa-solid fa-trash fs-5"></i></a>
              </td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</body>

</html>