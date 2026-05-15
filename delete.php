<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM game WHERE id_game = $id");

header("Location: inventory.php");
?>