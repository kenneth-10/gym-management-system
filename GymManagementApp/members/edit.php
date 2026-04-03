<?php
include('../config.php');

$member = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM members WHERE member_id = $id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $member = $result->fetch_assoc();
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['member_id'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $plan = $_POST['plan_id'];
    $join_date = $_POST['join_date'];

    $sql = "
        UPDATE members 
        SET first_name='$first', last_name='$last', email='$email', phone='$phone', plan_id='$plan', join_date='$join_date'
        WHERE member_id=$id
    ";

    if ($conn->query($sql)) {
        header("Location: list.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$plans = $conn->query("SELECT plan_id, plan_name FROM membershipplans");
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(120deg, #020617, #0f172a);
    color: #e5e7eb;
    font-family: 'Segoe UI', sans-serif;
}

.card {
    background: rgba(255,255,255,0.05);
    border-radius: 18px;
    border: none;
    box-shadow: 0 0 25px rgba(34,211,238,0.25);
}

.form-control, .form-select {
    background: #020617;
    color: #e5e7eb;
    border: 1px solid #334155;
}

.form-control:focus, .form-select:focus {
    border-color: #22d3ee;
    box-shadow: 0 0 10px rgba(34,211,238,0.6);
    background: #020617;
    color: #fff;
}

label {
    color: #22d3ee;
    font-weight: 500;
}

.btn-success {
    background: linear-gradient(90deg, #22c55e, #16a34a);
    border: none;
}

.btn-secondary {
    background: #334155;
    border: none;
}
</style>
</head>

<body>

<div class="container mt-5" style="max-width: 600px;">

<div class="card p-4">
    <h4 class="mb-4 text-center">✏️ Edit Member</h4>

    <?php if ($member): ?>
    <form method="POST">
        <input type="hidden" name="member_id" value="<?= $member['member_id'] ?>">

        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($member['first_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($member['last_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($member['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($member['phone']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Membership Plan</label>
            <select name="plan_id" class="form-select" required>
                <option value="">-- Select Plan --</option>
                <?php 
                mysqli_data_seek($plans, 0); // Reset pointer
                while ($p = $plans->fetch_assoc()): ?>
                    <option value="<?= $p['plan_id'] ?>" <?= $p['plan_id'] == $member['plan_id'] ? 'selected' : '' ?>>
                        <?= $p['plan_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Join Date</label>
            <input type="date" name="join_date" class="form-control" value="<?= $member['join_date'] ?>" required>
        </div>

        <div class="text-center">
            <button name="update" class="btn btn-success px-4">Update Member</button>
            <a href="list.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
        </div>

    </form>
    <?php else: ?>
    <p class="text-center">Member not found.</p>
    <?php endif; ?>
</div>

</div>

</body>
</html>