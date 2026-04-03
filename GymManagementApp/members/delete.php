<?php
include('../config.php');
$id = $_GET['id'];
$conn->query("DELETE FROM Members WHERE member_id=$id");
header('Location: list.php');
?>