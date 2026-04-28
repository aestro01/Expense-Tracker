<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM expenses WHERE id=$id";
$conn->query($sql);

header("Location: index.php");
?>
