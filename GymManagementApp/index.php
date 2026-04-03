<?php
include('config.php');

// ==========================================
// CORE STATS (Feature Locked - Do Not Change)
// ==========================================
$members  = $conn->query("SELECT COUNT(*) total FROM members")->fetch_assoc()['total'];
$trainers = $conn->query("SELECT COUNT(*) total FROM trainers")->fetch_assoc()['total'];
$classes  = $conn->query("SELECT COUNT(*) total FROM classes")->fetch_assoc()['total'];
$revenue  = $conn->query("SELECT SUM(amount) total FROM payments")->fetch_assoc()['total'] ?? 0;

/* ACTIVE MEMBERS */
$active = $conn->query("
SELECT COUNT(*) total
FROM members m
JOIN membershipplans mp ON m.plan_id = mp.plan_id
WHERE DATE_ADD(m.join_date, INTERVAL mp.duration_days DAY) >= CURDATE()
")->fetch_assoc()['total'];

/* EXPIRED MEMBERS */
$expired = $conn->query("
SELECT COUNT(*) total
FROM members m
JOIN membershipplans mp ON m.plan_id = mp.plan_id
WHERE DATE_ADD(m.join_date, INTERVAL mp.duration_days DAY) < CURDATE()
")->fetch_assoc()['total'];

/* TODAY PAYMENTS */
$todayPayments = $conn->query("SELECT SUM(amount) total FROM payments WHERE DATE(payment_date)=CURDATE()")->fetch_assoc()['total'] ?? 0;

/* RECENT PAYMENTS */
$recentPayments = $conn->query("
SELECT m.first_name, m.last_name, p.amount, p.payment_date
FROM payments p
JOIN members m ON p.member_id=m.member_id
ORDER BY p.payment_date DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ken Fitness | Stronger Together</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    :root {
        --neon-cyan: #00f2ff;
        --deep-blue: #0a192f;
        --accent: #64ffda;
        --panel-bg: rgba(10, 25, 47, 0.85);
    }

    body {
        background-color: #020c1b;
        color: #ccd6f6;
        font-family: 'Segoe UI', Roboto, sans-serif;
        min-height: 100vh;
        overflow-x: hidden;
        position: relative;
    }

    /* KINETIC BACKGROUND PULSE */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at 50% 50%, rgba(0, 242, 255, 0.05), transparent 70%);
        z-index: -2;
        animation: pulse-bg 8s infinite alternate;
    }

    @keyframes pulse-bg {
        0% { transform: scale(1); opacity: 0.4; }
        100% { transform: scale(1.1); opacity: 0.7; }
    }

    /* NEON SLANT HEADING */
    .kinetic-title {
        font-weight: 800;
        font-size: 3.5rem;
        letter-spacing: -2px;
        background: linear-gradient(to right, #fff, var(--neon-cyan));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-transform: uppercase;
        font-style: italic;
        text-shadow: 0 0 15px rgba(0, 242, 255, 0.4);
    }

    /* NAV BAR */
    .navbar {
        background: rgba(2, 12, 27, 0.95) !important;
        backdrop-filter: blur(10px);
        border-bottom: 2px solid var(--neon-cyan);
        box-shadow: 0 0 20px rgba(0, 242, 255, 0.3);
    }

    /* KINETIC CARD (SLANTED & GLOWING) */
    .kinetic-card {
        background: var(--panel-bg);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(100, 255, 218, 0.1);
        border-left: 4px solid var(--neon-cyan);
        border-radius: 4px;
        padding: 30px;
        transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        overflow: hidden;
        /* Dynamic Slant */
        clip-path: polygon(0 0, 100% 0, 96% 100%, 0% 100%);
    }

    .kinetic-card:hover {
        border-left: 8px solid var(--accent);
        transform: translateY(-5px) scale(1.01);
        box-shadow: 0 10px 30px rgba(0, 242, 255, 0.2);
    }

    /* Dumbbell Icon Decoration */
    .kinetic-card::after {
        content: "\F320"; /* Dumbbell Icon */
        font-family: "bootstrap-icons";
        position: absolute;
        bottom: -15px;
        right: 10px;
        font-size: 6rem;
        color: rgba(100, 255, 218, 0.02);
        z-index: 0;
    }

    .card-stat-label {
        font-size: 0.75rem;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: bold;
        margin-bottom: 10px;
        display: block;
    }

    .card-stat-value {
        font-size: 2.8rem;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    /* NEON BLUEPRINT TABLE - FIXED TRANSPARENCY & BORDER */
    .neon-table-container {
        border-radius: 8px;
        border: 2px solid var(--neon-cyan); /* Stronger Neon Border */
        box-shadow: 0 0 20px rgba(0, 242, 255, 0.2); /* Neon Glow */
        overflow: hidden;
        background: transparent; /* Changed from #000 to transparent */
    }

    .blueprint-table {
        margin: 0;
        background-color: transparent !important; /* Forces transparency */
        color: #fff !important;
    }

    .blueprint-table thead th {
        background: rgba(2, 12, 27, 0.8);
        color: var(--neon-cyan) !important;
        border-bottom: 2px solid var(--neon-cyan);
        padding: 18px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
    }

    .blueprint-table td {
        padding: 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        vertical-align: middle;
        background: transparent !important; /* Ensures cells don't have white background */
    }

    /* KINETIC BUTTONS */
    .btn-kinetic {
        background: transparent;
        border: 1px solid var(--neon-cyan);
        color: var(--neon-cyan);
        border-radius: 0;
        padding: 12px 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: bold;
        transition: 0.3s;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-kinetic::before {
        content: "";
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(0, 242, 255, 0.2), transparent);
        transition: 0.5s;
    }

    .btn-kinetic:hover::before {
        left: 100%;
    }

    .btn-kinetic:hover {
        background: rgba(0, 242, 255, 0.1);
        color: #fff;
        border-color: #fff;
        box-shadow: 0 0 20px var(--neon-cyan);
    }

    .report-btn {
        border-color: var(--accent);
        color: var(--accent);
    }
    .report-btn:hover {
        background: rgba(100, 255, 218, 0.1);
        box-shadow: 0 0 20px var(--accent);
    }

    /* Divider */
    .section-divider {
        border-top: 1px solid rgba(100, 255, 218, 0.15);
        position: relative;
        margin: 30px 0;
    }
    .section-divider-label {
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        background: #0a192f;
        padding: 0 15px;
        color: var(--accent);
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
    }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3 fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">
            <i class="bi bi-heptagon-fill text-info me-2"></i>KEN FITNESS HUB
        </span>
        <div class="d-flex align-items-center">
            <span class="text-secondary small me-3">OPERATOR: <span class="text-info fw-bold">Kenneth Olivero</span></span>
            <span class="badge border border-info text-info rounded-0 p-2">
                <i class="bi bi-clock me-1"></i><?php echo date("l, d M Y"); ?>
            </span>
        </div>
    </div>
</nav>

<div class="container py-5 mt-5">

    <div class="row mb-5 pt-4 align-items-center">
        <div class="col-md-9">
            <h1 class="kinetic-title">GYM MANAGEMENT SYSTEM</h1>
            <p class="text-secondary fw-bold" style="letter-spacing: 3px; font-size: 0.8rem;">
                No Excuses. <span class="text-info">Just Results.</span> 
            </p>
        </div>
        <div class="col-md-3 text-end">
            <div class="p-3 border border-info text-center" style="background:rgba(0,0,0,0.3)">
                <div class="card-stat-label">System Safety</div>
                <div class="text-success fw-bold"><i class="bi bi-shield-check me-2"></i>SECURED</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="kinetic-card">
                <span class="card-stat-label">All Members</span>
                <div class="d-flex align-items-end justify-content-between">
                    <span class="card-stat-value"><?= $members ?></span>
                    <i class="bi bi-people-fill fs-2 text-info opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kinetic-card" style="border-left-color: var(--accent);">
                <span class="card-stat-label">Active Members</span>
                <div class="d-flex align-items-end justify-content-between">
                    <span class="card-stat-value" style="color: var(--accent);"><?= $active ?></span>
                    <i class="bi bi-lightning-charge-fill fs-2 text-info opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kinetic-card" style="border-left-color: #f63e3e;">
                <span class="card-stat-label">Expired Members</span>
                <div class="d-flex align-items-end justify-content-between">
                    <span class="card-stat-value text-danger"><?= $expired ?></span>
                    <i class="bi bi-person-x-fill fs-2 text-danger opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kinetic-card">
                <span class="card-stat-label">Total Revenue</span>
                <div class="d-flex align-items-end justify-content-between">
                    <span class="card-stat-value text-info">₹<?= number_format($revenue) ?></span>
                    <i class="bi bi-currency-exchange fs-2 text-info opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-5 mb-5">
        
        <div class="col-lg-8">
            <div class="neon-table-container">
                <div class="p-3 border-bottom border-info d-flex justify-content-between align-items-center" style="background:rgba(255,255,255,0.03)">
                    <span class="card-stat-label m-0">Recent PAYMENTS</span>
                    <span class="badge bg-dark border border-info text-info">LIVE FEED</span>
                </div>
                <table class="table blueprint-table">
                    <thead>
                        <tr>
                            <th>MEMBER NAME</th>
                            <th>PAID</th>
                            <th>TIME</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recentPayments->fetch_assoc()){ ?>
                        <tr>
                            <td class="fw-bold text-white">
                                <i class="bi bi-person-circle me-2 text-secondary"></i>
                                <?= htmlspecialchars($row['first_name']." ".$row['last_name']) ?>
                            </td>
                            <td class="text-info fw-bold">₹<?= number_format($row['amount']) ?></td>
                            <td class="text-secondary small"><?= date('d M Y', strtotime($row['payment_date'])) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="kinetic-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="card-stat-label mb-4">MANAGE</span>
                    
                    <div class="d-grid gap-3">
                        <a href="members/list.php" class="btn btn-kinetic">
                            <i class="bi bi-people me-2"></i>Members List
                        </a>
                        <a href="trainers/list.php" class="btn btn-kinetic">
                            <i class="bi bi-person-badge me-2"></i>Trainers List
                        </a>
                        <a href="classes/list.php" class="btn btn-kinetic">
                            <i class="bi bi-calendar3 me-2"></i> Schedules
                        </a>
                        <a href="payments/list.php" class="btn btn-kinetic">
                            <i class="bi bi-wallet2 me-2"></i>payments
                        </a>

                        <div class="section-divider">
                            <span class="section-divider-label">reports</span>
                        </div>

                        <a href="reports/monthly_payments.php" class="btn btn-kinetic report-btn">
                            <i class="bi bi-graph-up me-2"></i>Monthly Revenue
                        </a>
                        <a href="reports/plan_usage.php" class="btn btn-kinetic report-btn">
                            <i class="bi bi-pie-chart me-2"></i>Plan Distribution
                        </a>
                    </div>
                </div>

                <div class="mt-5 p-3 border border-info text-center" style="background: #000;">
                    <div class="card-stat-label">Collected Today</div>
                    <h2 class="text-white mt-2 fw-bold">₹<?= number_format($todayPayments) ?></h2>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>