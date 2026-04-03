<?php
include('../config.php');

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$payment_id = $_GET['id'];

/* Fetch payment details */
$payment = $conn->query("
    SELECT * FROM payments WHERE payment_id = $payment_id
")->fetch_assoc();

/* Fetch members for dropdown */
$members = $conn->query("
    SELECT member_id, first_name, last_name
    FROM members
    ORDER BY first_name
");

/* Update payment */
if (isset($_POST['update_payment'])) {
    $member_id = $_POST['member_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];

    $conn->query("
        UPDATE payments SET
            member_id = '$member_id',
            amount = '$amount',
            payment_date = '$payment_date'
        WHERE payment_id = $payment_id
    ");

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment | Elite Gym</title>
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
        margin-bottom: 5px;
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
    .btn-warning {
        background: linear-gradient(45deg, #facc15, #eab308);
        border: none;
        box-shadow: 0 0 12px rgba(250, 204, 21, 0.6);
        border-radius: 20px;
        padding: 12px 25px;
        font-weight: bold;
        color: #000;
        transition: 0.3s;
    }

    .btn-warning:hover {
        transform: scale(1.02);
        box-shadow: 0 0 20px rgba(250, 204, 21, 0.8);
        color: #000;
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid #6c757d;
        border-radius: 20px;
        padding: 10px 25px;
        color: #fff;
        transition: 0.3s;
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }
    </style>
</head>

<body>
<div class="container">
    <div class="text-center mb-4">
        <h3><i class="bi bi-pencil-square me-2"></i>Edit Payment</h3>
        <p class="text-secondary small">PAYMENT MODIFICATION</p>
    </div>

    <div class="card p-5">
        <form method="POST">

            <div class="mb-4">
                <label class="form-label">Member</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Select Member --</option>
                    <?php while ($m = $members->fetch_assoc()): ?>
                        <option value="<?= $m['member_id']; ?>"
                            <?= ($m['member_id'] == $payment['member_id']) ? 'selected' : ''; ?>>
                            <?= $m['first_name'] . ' ' . $m['last_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Amount Paid (₹)</label>
                <input type="number" name="amount" class="form-control"
                       value="<?= $payment['amount']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control"
                       value="<?= $payment['payment_date']; ?>" required>
            </div>

            <div class="d-flex justify-content-between mt-5">
                <a href="list.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
                <button type="submit" name="update_payment" class="btn btn-warning">
                    Update Payment <i class="bi bi-save ms-2"></i>
                </button>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>