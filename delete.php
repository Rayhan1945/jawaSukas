<?php
include 'koneksi.php'; 

$id = $_GET['id'];

$query = "DELETE FROM menu WHERE id = $id";
$result = mysqli_query($connect, $query);

header('Location: web.php');
?>