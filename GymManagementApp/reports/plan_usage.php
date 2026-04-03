<?php
include('../config.php');

// Fetch plan usage
$sql = "
    SELECT mp.plan_name, COUNT(m.member_id) AS total
    FROM membershipplans mp
    LEFT JOIN members m 
        ON m.plan_id = mp.plan_id
    GROUP BY mp.plan_id, mp.plan_name
";
$result = $conn->query($sql);

$plans = [];
$counts = [];

while ($row = $result->fetch_assoc()) {
    $plans[]  = $row['plan_name'];
    $counts[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Usage | Elite Gym</title>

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
        text-transform: uppercase;
        letter-spacing: 2px;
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

    /* --- ARCHITECT LEGEND PANEL --- */
    .legend-card {
        background: rgba(34, 211, 238, 0.05);
        border: 1px solid #22d3ee;
        border-radius: 15px;
        padding: 25px;
        box-shadow: inset 0 0 15px rgba(34, 211, 238, 0.2);
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        font-size: 0.95rem;
        border-bottom: 1px solid rgba(34, 211, 238, 0.1);
        padding-bottom: 8px;
    }

    .color-box {
        width: 14px;
        height: 14px;
        border-radius: 3px;
        margin-right: 12px;
        box-shadow: 0 0 8px currentColor;
    }

    /* NAVIGATION BUTTONS */
    .btn-outline-info {
        border-color: #22d3ee;
        color: #22d3ee;
        border-radius: 20px;
        padding: 8px 20px;
    }

    .btn-outline-info:hover {
        background: #22d3ee;
        color: #000;
        box-shadow: 0 0 15px #22d3ee;
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid #6c757d;
        border-radius: 20px;
        padding: 8px 20px;
    }
    </style>
</head>

<body>

<div class="container pb-5">

    <div class="card p-5">
        <div class="text-center mb-5">
            <h3><i class="bi bi-pie-chart-fill me-2"></i>Membership Distribution</h3>
            <p class="text-secondary small">PLAN ANALYTICS // KEN FITNESS CLUB</p>
        </div>

        <?php if (count($plans) > 0): ?>
        <div class="row align-items-center g-5">
            <div class="col-md-7 d-flex justify-content-center">
                <div style="width: 100%; max-width: 380px; filter: drop-shadow(0 0 15px rgba(34, 211, 238, 0.3));"> 
                    <canvas id="planChart"></canvas>
                </div>
            </div>

            <div class="col-md-5">
                <div class="legend-card">
                    <h6 class="mb-4 text-info uppercase small tracking-widest"><i class="bi bi-info-circle me-2"></i>Plan Insights</h6>

                    <?php
                    // Professional Neon Palette
                    $colors = ['#22d3ee', '#6366f1', '#a855f7', '#f43f5e', '#fbbf24'];
                    $totalPlans = array_sum($counts);

                    foreach ($plans as $i => $plan):
                        $currentColor = $colors[$i % count($colors)];
                        $percent = $totalPlans > 0 ? round(($counts[$i] / $totalPlans) * 100, 1) : 0;
                    ?>
                        <div class="legend-item">
                            <div class="color-box" style="background: <?= $currentColor ?>; color: <?= $currentColor ?>;"></div>
                            <div class="flex-grow-1">
                                <span style="color: <?= $currentColor ?>; font-weight: 700;"><?= htmlspecialchars($plan) ?></span>
                                <div class="text-secondary small"><?= $counts[$i] ?> Members Assigned</div>
                            </div>
                            <div class="fw-bold text-info"><?= $percent ?>%</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                <p class="mt-3 text-warning">No membership data found in the core database.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5 d-flex justify-content-center gap-3">
        <a href="monthly_payments.php" class="btn btn-outline-info">
            <i class="bi bi-calendar-check me-2"></i>Monthly Revenue
        </a>
        <a href="../index.php" class="btn btn-secondary">
            <i class="bi bi-house-door me-2"></i>Back to Dashboard
        </a>
    </div>

</div>

<?php if (count($plans) > 0): ?>
<script>
const labels = <?= json_encode($plans) ?>;
const data = <?= json_encode($counts) ?>;
const total = data.reduce((a,b) => a + b, 0);

new Chart(document.getElementById('planChart'), {
    type: 'doughnut', // Changed to doughnut for a more modern "Architect" look
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: ['#22d3ee', '#6366f1', '#a855f7', '#f43f5e', '#fbbf24'],
            borderColor: '#000',
            borderWidth: 4,
            hoverOffset: 20
        }]
    },
    options: {
        cutout: '70%', // Inner hole size
        plugins: {
            tooltip: {
                backgroundColor: '#020617',
                titleColor: '#22d3ee',
                bodyColor: '#fff',
                borderColor: '#22d3ee',
                borderWidth: 1,
                padding: 12,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        const value = context.raw;
                        const percent = ((value / total) * 100).toFixed(1);
                        return ` ${context.label}: ${value} Members (${percent}%)`;
                    }
                }
            },
            legend: {
                display: false // Custom legend used above
            }
        }
    }
});
</script>
<?php endif; ?>

</body>
</html>