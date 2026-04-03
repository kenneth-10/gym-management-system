<?php
include('../config.php');
$id = $_GET['id'];
$conn->query("DELETE FROM Trainers WHERE trainer_id=$id");
header('Location: list.php');
?>