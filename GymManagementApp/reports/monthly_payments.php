<?php
include('../config.php');

$sql = "
    SELECT 
        YEAR(payment_date) AS year,
        MONTH(payment_date) AS month,
        DATE_FORMAT(MIN(payment_date), '%M %Y') AS month_name,
        SUM(amount) AS total_amount
    FROM payments
    GROUP BY YEAR(payment_date), MONTH(payment_date)
    ORDER BY YEAR(payment_date), MONTH(payment_date)
";
$result = $conn->query($sql);

$months = [];
$totals = [];

while ($row = $result->fetch_assoc()) {
    $months[] = $row['month_name'];
    $totals[] = $row['total_amount'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Revenue | Elite Gym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    /* ===== NEON GYM THEME ===== */
    body {
        background: radial-gradient(circle at top, #020617, #000000);
        color: #f9fafb;
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
    }

    h3 {
        color: #22d3ee;
        text-shadow: 0 0 12px #22d3ee;
    }

    .container { margin-top: 40px; }

    /* --- INTENSE NEON CARD BORDER --- */
    .card {
        background: #000000 !important; /* Pure Black Background */
        border-radius: 22px;
        border: 2px solid #22d3ee; /* Intense Cyan Border */
        box-shadow: 
            0 0 25px rgba(34, 211, 238, 0.7), 
            0 0 45px rgba(34, 211, 238, 0.2), 
            inset 0 0 20px rgba(34, 211, 238, 0.1);
        overflow: hidden;
    }

    /* --- THE NEON BLACK TABLE FIX --- */
    .table-container {
        background-color: #000000 !important;
        border-radius: 15px;
        overflow: hidden;
    }

    .table {
        margin-bottom: 0 !important;
        background-color: #000000 !important; /* Total black background */
        color: #ffffff !important; /* Force text white */
    }

    /* Target all possible table children to block white backgrounds from Bootstrap */
    .table > :not(caption) > * > * {
        background-color: #000000 !important;
        color: #ffffff !important;
        box-shadow: none !important;
        border-bottom: 1px solid rgba(34, 211, 238, 0.3) !important;
    }

    .table thead th {
        color: #22d3ee !important; /* Cyan headers */
        text-transform: uppercase;
        letter-spacing: 1px;
        background-color: #000000 !important;
        border-bottom: 2px solid #22d3ee !important;
        padding: 15px !important;
    }

    .table tbody tr:hover td {
        background-color: rgba(34, 211, 238, 0.15) !important;
        color: #ffffff !important;
    }

    /* UTILITY */
    .btn-outline-light {
        border-color: #22d3ee;
        color: #03dafb;
        box-shadow: 0 0 10px rgba(34,211,238,0.6);
        border-radius: 20px;
    }

    .btn-outline-light:hover {
        background: #16c7ea;
        color: #000000;
    }
    </style>
</head>

<body>

<div class="container pb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-graph-up-arrow me-2"></i>Monthly Revenue Analytics</h3>
        <a href="../index.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-house-door me-1"></i> Dashboard
        </a>
    </div>

    <div class="card p-4 mb-5">
        <canvas id="monthlyChart" height="100"></canvas>
    </div>

    <div class="card p-4">
        <h5 class="mb-4 text-secondary uppercase small" style="letter-spacing: 2px;">Data Logs // Financial Year 2026</h5>
        <div class="table-container">
            <table class="table table-borderless align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Billing Month</th>
                        <th>Total Collection (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($months as $index => $month):
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td class="fw-bold"><?= $month ?></td>
                        <td class="text-info">₹<?= number_format($totals[$index], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Monthly Revenue',
            data: <?= json_encode($totals) ?>,
            backgroundColor: 'rgba(34, 211, 238, 0.6)',
            borderColor: '#22d3ee',
            borderWidth: 2,
            hoverBackgroundColor: 'rgba(34, 211, 238, 0.9)',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { 
                labels: { 
                    color: '#22d3ee',
                    font: { size: 14, weight: 'bold' } 
                } 
            }
        },
        scales: {
            x: { 
                grid: { color: 'rgba(255, 255, 255, 0.1)' },
                ticks: { color: '#e5e7eb' } 
            },
            y: { 
                grid: { color: 'rgba(255, 255, 255, 0.1)' },
                ticks: { color: '#e5e7eb' } 
            }
        }
    }
});
</script>

</body>
</html>