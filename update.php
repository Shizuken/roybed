<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$platform = $_POST['platform'];
$developer = $_POST['developer'];
$category = $_POST['category'];

// check if new image uploaded
if ($_FILES['image']['tmp_name']) {
    $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
    $sql = "UPDATE game SET 
        name_game='$name',
        price='$price',
        id_platform='$platform',
        id_developer='$developer',
        id_category='$category',
        image='$image'
        WHERE id_game=$id";
} else {
    $sql = "UPDATE game SET 
        name_game='$name',
        price='$price',
        id_platform='$platform',
        id_developer='$developer',
        id_category='$category'
        WHERE id_game=$id";
}

mysqli_query($conn, $sql);

header("Location: inventory.php");
?>