<?php
include('../config.php');

// Get sort and search
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'payment_date';
$search = isset($_GET['search']) ? $_GET['search'] : '';

/*
  We calculate:
  - Total plan price
  - Total amount paid by member
  - Amount left = plan price - total paid
*/

$order_by = "";
switch ($sort_by) {
    case 'payment_date':
        $order_by = "ORDER BY p.payment_date DESC";
        break;
    case 'member_name':
        $order_by = "ORDER BY m.first_name ASC, m.last_name ASC";
        break;
    case 'amount':
        $order_by = "ORDER BY p.amount DESC";
        break;
    default:
        $order_by = "ORDER BY p.payment_date DESC";
}

$where_clause = "";
if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $where_clause = "WHERE (m.first_name LIKE '%$search_escaped%' OR m.last_name LIKE '%$search_escaped%')";
}

$sql = "
SELECT 
    p.payment_id,
    p.payment_date,
    p.amount AS paid_amount,
    m.member_id,
    m.first_name,
    m.last_name,
    mp.plan_name,
    mp.price AS plan_price,
    IFNULL(tp.total_paid,0) AS total_paid
FROM payments p
JOIN members m ON p.member_id = m.member_id
JOIN membershipplans mp ON m.plan_id = mp.plan_id

LEFT JOIN (
    SELECT member_id, SUM(amount) AS total_paid
    FROM payments
    GROUP BY member_id
) tp ON tp.member_id = m.member_id

$where_clause
$order_by
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments | Neon Gym</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">

<style>
/* ===== NEON GYM THEME ===== */

body {
    background: radial-gradient(circle at top, #020617, #000000);
    color: #f9fafb;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
h3 {
    color: #22d3ee;
    text-shadow: 0 0 12px #22d3ee;
}

.container {
    margin-top: 40px;
}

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

/* --- NEON TABLE FIX --- */
.table {
    color: #ffffff !important; /* Force White Text */
    background: #000000 !important;
    margin-bottom: 0;
}

.table thead {
    background: rgba(34, 211, 238, 0.15) !important;
    border-bottom: 2px solid #22d3ee;
}

.table thead th {
    color: #22d3ee !important; /* Cyan Header Text */
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 15px;
    border: none !important;
}

.table tbody tr {
    background: transparent !important;
    transition: 0.3s;
}

.table tbody tr:hover {
    background: rgba(34, 211, 238, 0.15) !important;
    box-shadow: inset 0 0 15px rgba(34, 211, 238, 0.4);
}

.table td {
    padding: 15px;
    color: #ffffff !important;
    border-bottom: 1px solid rgba(34, 211, 238, 0.2) !important;
    vertical-align: middle;
}

/* NEON BUTTONS & BADGES */
.btn-sm {
    border-radius: 20px;
    padding: 6px 15px;
}

.btn-success {
    background: linear-gradient(45deg, #22c55e, #16a34a);
    border: none;
    box-shadow: 0 0 12px rgba(34,197,94,0.7);
}

.btn-warning {
    background: linear-gradient(45deg, #facc15, #eab308);
    border: none;
    box-shadow: 0 0 12px rgba(250,204,21,0.6);
    color: #000;
}

.btn-danger {
    background: linear-gradient(45deg, #ef4444, #dc2626);
    border: none;
    box-shadow: 0 0 12px rgba(239,68,68,0.7);
}

.btn-outline-light {
    border-color: #22d3ee;
    color: #03dafb;
    box-shadow: 0 0 10px rgba(34,211,238,0.6);
}

.btn-outline-light:hover {
    background: #16c7ea;
    color: #000000;
}

.badge {
    padding: 8px 12px;
    border-radius: 12px;
}

.form-label { color: #22d3ee; font-weight: 500; }
.form-select {
    background: rgba(34, 211, 238, 0.1);
    border: 1px solid #22d3ee;
    color: #f9fafb;
    border-radius: 8px;
}
.form-select:focus {
    border-color: #22d3ee;
    box-shadow: 0 0 10px rgba(34,211,238,0.5);
    background: rgba(34, 211, 238, 0.15);
}
.form-control {
    background: rgba(34, 211, 238, 0.1);
    border: 1px solid #22d3ee;
    color: #f9fafb;
    border-radius: 8px;
}
.form-control:focus {
    border-color: #22d3ee;
    box-shadow: 0 0 10px rgba(34,211,238,0.5);
    background: rgba(34, 211, 238, 0.15);
}
.btn-primary { background: linear-gradient(45deg, #3b82f6, #1d4ed8); border: none; box-shadow: 0 0 12px rgba(59,130,246,0.7); }
</style>
</head>

<body>

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>💳 Payments</h3>
    <div>
        <a href="add.php" class="btn btn-success btn-sm me-2">
            <i class="bi bi-plus-circle"></i> Add Payment
        </a>
        <a href="../index.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
    </div>
</div>

<!-- Sort Form -->
<div class="card mb-4 p-3">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <label class="form-label text-info">Sort By</label>
            <select name="sort_by" class="form-select" onchange="this.form.submit()">
                <option value="payment_date" <?= $sort_by == 'payment_date' ? 'selected' : '' ?>>Payment Date (Newest First)</option>
                <option value="member_name" <?= $sort_by == 'member_name' ? 'selected' : '' ?>>Member Name (A-Z)</option>
                <option value="amount" <?= $sort_by == 'amount' ? 'selected' : '' ?>>Amount (Highest First)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label text-info">Search by Member Name</label>
            <input type="text" name="search" class="form-control" placeholder="Enter member name..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </div>
    </form>
</div>

<div class="card p-4">

<table class="table table-borderless align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Member</th>
            <th>Plan</th>
            <th>Plan Amount</th>
            <th>Paid Now</th>
            <th>Total Paid</th>
            <th>Amount Left</th>
            <th>Payment Date</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>

    <tbody>
<?php
$i = 1;
$today = date('Y-m-d');
while ($row = $result->fetch_assoc()):
    $amountLeft = $row['plan_price'] - $row['total_paid'];
    if ($amountLeft < 0) $amountLeft = 0;
?>
<tr>
    <td><?= $i++ ?></td>
    <td class="fw-bold"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
    <td><?= htmlspecialchars($row['plan_name']) ?></td>
    <td>₹<?= number_format($row['plan_price'], 2) ?></td>
    <td class="text-info">₹<?= number_format($row['paid_amount'], 2) ?></td>
    <td>₹<?= number_format($row['total_paid'], 2) ?></td>
    <td>
        <span class="badge <?= $amountLeft <= 0 ? 'bg-success' : 'bg-warning text-dark' ?>">
            ₹<?= number_format($amountLeft, 2) ?>
        </span>
    </td>
    <td class="small"><?= date('d M Y', strtotime($row['payment_date'])) ?></td>
    <td class="text-center">
        <a href="edit.php?id=<?= $row['payment_id'] ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i> Edit
        </a>
        <a href="delete.php?id=<?= $row['payment_id'] ?>"
           onclick="return confirm('Delete this payment?')"
           class="btn btn-danger btn-sm">
           <i class="bi bi-trash"></i> Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
    </tbody>
</table>

</div>
</div>

</body>
</html>