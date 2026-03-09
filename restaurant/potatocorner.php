<?php
include "db_conn.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
    $menu_id = $_POST['menu_name'];
    header("Location: potatocorner.php?id=$menu_id");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font -->
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        .potatobg {
            position: relative;
            /* Essential for positioning the background layer */
            min-height: 100vh;
            overflow: hidden;
        }

        .potatobg::before {
            content: "";

            height: 100%;
            width: 100%;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;

            position: absolute;
            top: 0;
            left: 0;
            z-index: -1;

            filter: blur(8px);
            background-image: url('images/potatocornerbg.jpg');
            transform: scale(1.1);
        }

        .titletext {
            text-shadow: 3px 0 green, -3px 0 green, 0 3px green, 0 -3px green, 2px 2px green, -2px -2px green, -2px 2px green, 2px -2px green;
            width: 450px;
        }
    </style>
    <title>Potato Corner Menu</title>
</head>

<body>
    <div class="potatobg">
        <h1
            class="text-center border border-success text-warning p-2 mx-auto rounded-pill mt-5 shadow-lg fw-semibold titletext">
            Potato Corner Menu
        </h1>
        <div class="container d-flex justify-content-center">
            <form action="" method="post" style="width:50vw; min-width:300px;">
                <div class="mb-3">
                    <label class="form-label">Select Menu:</label>
                    <select class="form-control" name="menu_name">
                        <?php
                        $sql = "SELECT ID, Name
                    FROM menus;";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                if ($row["ID"] != $id) {
                                    echo '<option value="' . $row["ID"] . '">Menu ' . $row["Name"] . '</option>';
                                } else {
                                    echo '<option value="' . $row["ID"] . '" selected>Menu ' . $row["Name"] . '</option>';
                                }
                            }
                        } else {
                            echo "No Menus Created";
                        }
                        ?>
                    </select>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-success" name="submit">Update</button>
                </div>
            </form>
        </div>
        <div class="d-flex flex-wrap justify-content-center mx-auto p-5" style=" max-width:900px;">
            <?php
            $sql = "SELECT Products.*   
                    FROM Products 
                    INNER JOIN menuproducts ON Products.ID = menuproducts.ProductID
                    WHERE menuproducts.MenuID = $id;";
            // Execute the SQL query
            $result = $conn->query($sql);
            // Process the result set
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo '
                        <div class="card p-3 mb-3 ms-2 me-2 d-flex" style="width:40%;  box-shadow: 0px 0px 20px black;">
                            <img src="' . $row["imagePath"] . '"class="card-img-top object-fit-contain h-100">
                            <div class="card-body align-self-center mt-2 border-top">
                                <h5 class="card-title"> ' . $row["Name"] . '</h5>
                                <p class="card-subtitle"> ' . $row["Price"] . ' PHP </p>
                            </div>
                        </div>
                        ';
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>
        </div>
        <h5 style="text-align:center; color: green;"> POTATOCORNERPRICE.COM </h5>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>