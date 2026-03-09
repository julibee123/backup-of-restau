<?php
include "db_conn.php";
$id = $_GET["id"];
$sql = "DELETE FROM `menuproducts` WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: edit-menu.php?msg=Data deleted successfully&id=" . $id);
} else {
    echo "Failed: " . mysqli_error($conn);
}