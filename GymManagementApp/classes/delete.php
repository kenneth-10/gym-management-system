<?php
include('../config.php');
$id = $_GET['id'];
$conn->query("DELETE FROM Classes WHERE class_id=$id");
header('Location: list.php');
?>