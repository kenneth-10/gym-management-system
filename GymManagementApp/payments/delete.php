<?php
include('../config.php');

if (isset($_GET['id'])) {
    $payment_id = $_GET['id'];
    $conn->query("DELETE FROM payments WHERE payment_id = $payment_id");
}

header("Location: list.php");
exit;