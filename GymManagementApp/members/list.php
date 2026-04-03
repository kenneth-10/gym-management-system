<?php
include('../config.php');

// Get filters
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'payment_date';
$filter_plan = isset($_GET['filter_plan']) ? $_GET['filter_plan'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build SQL
$where_clauses = [];
if ($filter_plan) {
    $where_clauses[] = "plan_name = '" . $conn->real_escape_string($filter_plan) . "'";
}

if ($filter_status == 'active') {
    $where_clauses[] = "(join_date IS NOT NULL AND (DATE_ADD(join_date, INTERVAL duration_days DAY) IS NULL OR DATE_ADD(join_date, INTERVAL duration_days DAY) >= CURDATE()))";
} elseif ($filter_status == 'expired') {
    $where_clauses[] = "(join_date IS NULL OR (DATE_ADD(join_date, INTERVAL duration_days DAY) IS NOT NULL AND DATE_ADD(join_date, INTERVAL duration_days DAY) < CURDATE()))";
}

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $where_clauses[] = "(first_name LIKE '%$search_escaped%' OR last_name LIKE '%$search_escaped%')";
}

$sql = "
    SELECT 
        member_id,
        first_name,
        last_name,
        join_date,
        plan_name,
        duration_days,
        DATE_ADD(join_date, INTERVAL duration_days DAY) AS end_date
    FROM member_plan_view
";

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$order_by = "";
switch ($sort_by) {
    case 'name':
        $order_by = "ORDER BY first_name ASC, last_name ASC";
        break;
    case 'payment_date':
        $order_by = "ORDER BY join_date DESC";
        break;
    case 'plan':
        $order_by = "ORDER BY plan_name ASC";
        break;
    default:
        $order_by = "ORDER BY join_date DESC";
}

$sql .= " " . $order_by;

$result = $conn->query($sql);

// Get plans for filter
$plans_result = $conn->query("SELECT DISTINCT plan_name FROM member_plan_view ORDER BY plan_name");
$plans = [];
while ($p = $plans_result->fetch_assoc()) {
    $plans[] = $p['plan_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Members | Neon Gym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">

    <style>
    body {
        background: radial-gradient(circle at top, #020617, #000000);
        color: #e5e7eb;
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
    }

    h3 {
        color: #22d3ee;
        text-shadow: 0 0 12px #22d3ee;
        font-weight: 600;
    }

    .container { margin-top: 40px; padding-bottom: 40px; }

    .card {
        background: #000000 !important;
        border-radius: 22px;
        border: 2px solid #22d3ee;
        box-shadow: 
            0 0 25px rgba(34, 211, 238, 0.7), 
            0 0 45px rgba(34, 211, 238, 0.2), 
            inset 0 0 20px rgba(34, 211, 238, 0.1);
        overflow: hidden;
    }

    .table {
        color: #ffffff !important; 
        background: #000000 !important;
        margin-bottom: 0;
    }

    .table thead {
        background: rgba(34, 211, 238, 0.15) !important;
        border-bottom: 2px solid #22d3ee;
    }

    .table thead th {
        color: #22d3ee !important; 
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 15px;
    }

    .table td {
        padding: 15px;
        border-bottom: 1px solid rgba(34, 211, 238, 0.1) !important;
        vertical-align: middle;
    }

    .expired-row {
        background: rgba(239, 68, 68, 0.15) !important;
        box-shadow: inset 0 0 20px rgba(239, 68, 68, 0.3);
    }
    
    .expired-row td {
        color: #fda4af !important;
        border-bottom: 1px solid rgba(239, 68, 68, 0.3) !important;
    }

    .table tbody tr:hover {
        background: rgba(34, 211, 238, 0.15) !important;
        box-shadow: inset 0 0 15px rgba(34, 211, 238, 0.4);
    }

    .badge { padding: 6px 12px; border-radius: 20px; text-transform: uppercase; font-size: 0.7rem; }
    .btn-sm { border-radius: 20px; padding: 5px 15px; }
    .btn-success { background: linear-gradient(45deg, #22c55e, #16a34a); border: none; box-shadow: 0 0 12px rgba(34,197,94,0.7); }
    .btn-warning { background: linear-gradient(45deg, #facc15, #eab308); border: none; box-shadow: 0 0 12px rgba(250,204,21,0.6); color: #000; }
    .btn-danger { background: linear-gradient(45deg, #ef4444, #dc2626); border: none; box-shadow: 0 0 12px rgba(239,68,68,0.7); }
    .btn-info { background: linear-gradient(45deg, #06b6d4, #0891b2); border: none; box-shadow: 0 0 12px rgba(6,182,212,0.7); color: #000; }
    .btn-outline-light { border-color: #22d3ee; color: #03dafb; box-shadow: 0 0 10px rgba(34,211,238,0.6); }
    .btn-outline-light:hover { background: #16c7ea; color: #000000; }

    .form-label { color: #22d3ee; font-weight: 500; }
    .form-select {
        background: rgba(34, 211, 238, 0.1);
        border: 1px solid #22d3ee;
        color: #e5e7eb;
        border-radius: 8px;
    }
    .form-select:focus {
        border-color: #22d3ee;
        box-shadow: 0 0 10px rgba(34,211,238,0.5);
        background: rgba(34, 211, 238, 0.15);
    }
    .btn-primary { background: linear-gradient(45deg, #3b82f6, #1d4ed8); border: none; box-shadow: 0 0 12px rgba(59,130,246,0.7); }
    .form-control {
        background: rgba(34, 211, 238, 0.1);
        border: 1px solid #22d3ee;
        color: #e5e7eb;
        border-radius: 8px;
    }
    .form-control:focus {
        border-color: #22d3ee;
        box-shadow: 0 0 10px rgba(34,211,238,0.5);
        background: rgba(34, 211, 238, 0.15);
    }
    </style>
</head>

<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>👥 Members</h3>
        <div>
            <a href="add.php" class="btn btn-success btn-sm me-2"><i class="bi bi-plus-lg"></i> Add Member</a>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4 p-3">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <label class="form-label text-info">Sort By</label>
                <select name="sort_by" class="form-select" onchange="this.form.submit()">
                    <option value="payment_date" <?= $sort_by == 'payment_date' ? 'selected' : '' ?>>Payment Date (Newest First)</option>
                    <option value="name" <?= $sort_by == 'name' ? 'selected' : '' ?>>Name (A-Z)</option>
                    <option value="plan" <?= $sort_by == 'plan' ? 'selected' : '' ?>>Plan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-info">Filter by Plan</label>
                <select name="filter_plan" class="form-select" onchange="this.form.submit()">
                    <option value="">All Plans</option>
                    <?php foreach ($plans as $plan): ?>
                        <option value="<?= htmlspecialchars($plan) ?>" <?= $filter_plan == $plan ? 'selected' : '' ?>><?= htmlspecialchars($plan) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-info">Filter by Status</label>
                <select name="filter_status" class="form-select" onchange="this.form.submit()">
                    <option value="all" <?= $filter_status == 'all' ? 'selected' : '' ?>>All Members</option>
                    <option value="active" <?= $filter_status == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="expired" <?= $filter_status == 'expired' ? 'selected' : '' ?>>Expired</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-info">Search by Name</label>
                <input type="text" name="search" class="form-control" placeholder="Enter member name..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-borderless align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member Name</th>
                        <th>Plan</th>
                        <th>Join Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $today = date('Y-m-d');
                    $i = 1;
                    while ($row = $result->fetch_assoc()):
                        
                        // ✅ FINAL STATUS LOGIC
                        $is_expired = (
                            !$row['join_date'] || 
                            ($row['end_date'] && $row['end_date'] < $today)
                        );
                    ?>
                    <tr class="<?= $is_expired ? 'expired-row' : '' ?>">
                        <td><?= $i++ ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['first_name'].' '.$row['last_name']) ?></td>
                        <td><span class="<?= $is_expired ? 'text-danger' : 'text-info' ?>"><?= htmlspecialchars($row['plan_name']) ?></span></td>

                        <!-- JOIN DATE -->
                        <td>
                            <?= $row['join_date'] 
                                ? date('d M Y', strtotime($row['join_date'])) 
                                : '-' ?>
                        </td>

                        <!-- END DATE -->
                        <td>
                            <?= $row['end_date'] 
                                ? date('d M Y', strtotime($row['end_date'])) 
                                : '-' ?>
                        </td>

                        <!-- STATUS -->
                        <td>
                            <?php if ($is_expired): ?>
                                <span class="badge bg-danger shadow-sm">Expired</span>
                            <?php else: ?>
                                <span class="badge bg-success shadow-sm">Active</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['member_id'] ?>" class="btn btn-warning btn-sm me-1"><i class="bi bi-pencil-square"></i></a>
                            <?php if ($is_expired): ?>
                                <a href="../payments/add.php?member_id=<?= $row['member_id'] ?>" class="btn btn-info btn-sm me-1" title="Add Payment"><i class="bi bi-cash"></i></a>
                            <?php endif; ?>
                            <a href="delete.php?id=<?= $row['member_id'] ?>" onclick="return confirm('Delete this member?')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>