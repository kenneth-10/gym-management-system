<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Membership Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">

    <!-- Heading -->
    <h2 class="text-center mb-4">Membership Payment Report</h2>

    <!-- Report Table -->
    <div class="card shadow bg-light text-dark p-3">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Member Name</th>
                    <th>Total Paid</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT 
                        m.first_name, 
                        m.last_name, 
                        COALESCE(SUM(p.amount),0) AS total_paid
                    FROM members m
                    LEFT JOIN payments p ON m.member_id = p.member_id
                    GROUP BY m.member_id";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['first_name']} {$row['last_name']}</td>
                        <td>₹ {$row['total_paid']}</td>
                      </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <!-- Buttons Section -->
    <div class="d-flex justify-content-center gap-4 mt-5">
        <a href="monthly_payments.php" class="btn btn-lg btn-primary px-4">
            📅 Monthly Payment Report
        </a>

        <a href="plan_usage.php" class="btn btn-lg btn-success px-4">
            📊 Plan Usage Report
        </a>
    </div>

</div>

</body>
</html>