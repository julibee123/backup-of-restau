<?php
// simple uploader used by add-product.php
$target_dir = "images/";
$target_file = $target_dir . basename($_FILES["image_path"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// validate that we actually have a file and it's an image
if (isset($_FILES["image_path"]) && $_FILES["image_path"]["error"] === UPLOAD_ERR_OK) {
    $check = getimagesize($_FILES["image_path"]["tmp_name"]);
    if ($check === false) {
        $uploadOk = 0;
    }
} else {
    $uploadOk = 0;
}

// don't overwrite existing files
if ($uploadOk && file_exists($target_file)) {
    $uploadOk = 0;
}

// perform upload if all checks passed
if ($uploadOk) {
    move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file);
}
?>