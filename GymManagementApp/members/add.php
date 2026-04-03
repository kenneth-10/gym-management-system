<?php
include('../config.php');

if (isset($_POST['save'])) {

    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $plan  = $_POST['plan_id'];

    $sql = "
        INSERT INTO members 
        (first_name, last_name, email, phone, plan_id, join_date)
        VALUES 
        ('$first', '$last', '$email', '$phone', '$plan', NULL)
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
<title>Add Member</title>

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
    <h4 class="mb-4 text-center">➕ Add New Member</h4>

    <form method="POST">

        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Membership Plan</label>
            <select name="plan_id" class="form-select" required>
                <option value="">-- Select Plan --</option>
                <?php while ($p = $plans->fetch_assoc()): ?>
                    <option value="<?= $p['plan_id'] ?>">
                        <?= $p['plan_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="text-center">
            <button name="save" class="btn btn-success px-4">Save Member</button>
            <a href="list.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
        </div>

    </form>
</div>

</div>

</body>
</html>