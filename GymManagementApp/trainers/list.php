<?php
include('../config.php');

$sql = "
    SELECT 
        trainer_id,
        first_name,
        last_name,
        specialization,
        phone,
        email
    FROM trainers
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Trainers | Neon Gym</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">

<style>
/* ===== NEON GYM THEME ===== */

body {
    background: radial-gradient(circle at top, #020617, #000000);
    color: #e5e7eb;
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

/* NEON BUTTONS */
.btn-sm {
    border-radius: 20px;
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
</style>
</head>

<body>

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>🧑‍🏫 Trainers</h3>
    <div>
        <a href="add.php" class="btn btn-success btn-sm me-2">+ Add Trainer</a>
        <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
    </div>
</div>

<div class="card p-4">

<table class="table table-borderless align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Trainer Name</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Email</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>

    <tbody>
<?php
$i = 1;
while ($row = $result->fetch_assoc()):
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['first_name'].' '.$row['last_name']) ?></td>
    <td><?= htmlspecialchars($row['specialization']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td class="text-center">
        <a href="edit.php?id=<?= $row['trainer_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete.php?id=<?= $row['trainer_id'] ?>"
           onclick="return confirm('Delete this trainer?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
    </tbody>
</table>

</div>
</div>

</body>
</html>