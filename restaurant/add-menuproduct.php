<?php
include "db_conn.php";
$id = $_GET["id"];

// Fetch Menu Name
$menu_query = mysqli_query($conn, "SELECT Name FROM menus WHERE ID = $id");
$menu_row = mysqli_fetch_assoc($menu_query);
$menu_name = $menu_row["Name"];
$header = "Location: edit-menu.php?id=" . $id;

// Get current products to pre-check checkboxes
$selected_products = [];
$get_pids = mysqli_query($conn, "SELECT ProductID FROM menuproducts WHERE MenuID = $id");
while ($row = mysqli_fetch_assoc($get_pids)) {
  $selected_products[] = $row['ProductID'];
}

// Handle form submission
if (isset($_POST["submit"])) {
  $new_list = $_POST['product_id'] ?? []; // Get checked IDs or empty array

  // Delete everything currently on THIS menu
  mysqli_query($conn, "DELETE FROM menuproducts WHERE MenuID = $id");

  // Insert new selection
  foreach ($new_list as $product_id) {
    mysqli_query($conn, "INSERT INTO menuproducts (MenuID, ProductID) VALUES ($id, $product_id)");
  }

  // If product list is different, update the menu's DateUpdated
  if (array_diff($selected_products, $new_list) || array_diff($new_list, $selected_products)) {
    mysqli_query($conn, "UPDATE menus SET DateUpdated = NOW() WHERE ID = $id");
    $header = "Location: edit-menu.php?id=" . $id . "&msg=Products updated successfully";
  }

  header($header);
  exit;
}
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

    <!-- Products -->
    <h1>Edit Product List for "<?php echo $menu_name ?>"</h1>
    <form action="" method="post">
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
                  <?php $checked = in_array($row["ID"], $selected_products) ? 'checked' : ''; ?>
                  <input type="checkbox" class="form-check-input" name="product_id[]" value="<?php echo $row["ID"] ?>"
                    <?php echo $checked; ?> style="border-color: #28a745;">
                </td>
              </tr>
              <?php
            }
            ?>
          </tbody>
        </table>
      </div>

      <div class="mt-3 mb-5">
        <button type="submit" name="submit" class="btn btn-success">Update</button>
        <a href="edit-menu.php?id=<?php echo $id ?>" class="btn btn-danger">Cancel</a>
      </div>
    </form>
  </div>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</body>

</html>