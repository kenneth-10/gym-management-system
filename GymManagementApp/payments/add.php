<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config.php');

if (isset($_POST['submit'])) {
    $member_id = $_POST['member_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];

    // Check membership status before allowing payment
    $check = "
        SELECT 
            m.join_date,
            mp.duration_days,
            DATE_ADD(m.join_date, INTERVAL mp.duration_days DAY) AS end_date
        FROM members m
        JOIN membershipplans mp ON m.plan_id = mp.plan_id
        WHERE m.member_id = $member_id
    ";

    $result = $conn->query($check);
    $row = $result->fetch_assoc();
    $today = date('Y-m-d');

    if($row && $row['end_date'] > $today) {
        echo "<script>
                alert('Member is still ACTIVE. Cannot add new payment.');
                window.location='list.php';
              </script>";
        exit();
    }

    // Insert payment
    $sql = "INSERT INTO payments (member_id, amount, payment_date) VALUES ('$member_id','$amount','$payment_date')";
    if($conn->query($sql)) {
        // AUTO-RENEW: Update join_date to the payment date
        $conn->query("UPDATE members SET join_date = '$payment_date' WHERE member_id = $member_id");
        
        echo "<script>
                alert('Payment added successfully & membership renewed!');
                window.location='list.php';
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Payment | Elite Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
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

    .container {
        margin-top: 60px;
    }

    /* --- INTENSE NEON CARD BORDER --- */
    .card {
        background: #000000 !important;
        border-radius: 22px;
        border: 2px solid #22d3ee;
        box-shadow: 
            0 0 25px rgba(34, 211, 238, 0.7), 
            0 0 45px rgba(34, 211, 238, 0.2), 
            inset 0 0 20px rgba(34, 211, 238, 0.1);
        max-width: 600px;
        margin: auto;
    }

    /* --- NEON FORM STYLING --- */
    .form-label {
        color: #22d3ee;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
    }

    .form-control, .form-select {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(34, 211, 238, 0.3) !important;
        color: #ffffff !important;
        border-radius: 12px;
        padding: 12px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #22d3ee !important;
        box-shadow: 0 0 10px rgba(34, 211, 238, 0.5) !important;
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Set dropdown option colors for visibility */
    option {
        background-color: #020617;
        color: white;
    }

    /* NEON BUTTONS */
    .btn-success {
        background: linear-gradient(45deg, #22c55e, #16a34a);
        border: none;
        box-shadow: 0 0 12px rgba(34,197,94,0.7);
        border-radius: 20px;
        padding: 10px 25px;
        font-weight: bold;
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid #6c757d;
        border-radius: 20px;
        padding: 10px 25px;
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h3><i class="bi bi-credit-card-2-back me-2"></i>Record New Payment</h3>
        <p class="text-secondary small">TRANSACTION TERMINAL</p>
    </div>

    <div class="card p-5">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Select Member</label>
                <select name="member_id" class="form-select" required>
                    <option value="">Choose an athlete...</option>
                    <?php
                    $members = $conn->query("SELECT member_id, first_name, last_name FROM members") or die($conn->error);
                    $selected_member = isset($_GET['member_id']) ? $_GET['member_id'] : '';
                    while($row = $members->fetch_assoc()){
                        $selected = ($row['member_id'] == $selected_member) ? 'selected' : '';
                        echo "<option value='{$row['member_id']}' $selected>{$row['first_name']} {$row['last_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Amount (₹)</label>
                <input type="number" name="amount" placeholder="e.g. 1500" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="d-flex justify-content-between mt-5">
                <a href="list.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to List
                </a>
                <button type="submit" name="submit" class="btn btn-success">
                    Confirm Payment <i class="bi bi-check2-circle ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>