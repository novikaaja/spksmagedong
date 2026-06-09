<?php

include '../config/database.php';

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM responden
    WHERE id='$id'"
);

header("Location:index.php");
exit;