<?php
include_once('config.php');

$id = $_POST['id']; 
$sql = "DELETE FROM users WHERE id=:id";
$prep = $conn->prepare($sql);
$prep->bindParam(':id', $id);
$prep->execute();

header("Location: home.php");
?>