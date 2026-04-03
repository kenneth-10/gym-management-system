<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config.php');

if(isset($_POST['submit'])){
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $spec = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "INSERT INTO Trainers (first_name, last_name, specialization, phone, email)
            VALUES ('$fname','$lname','$spec','$phone','$email')";

    $conn->query($sql) or die("Database error: " . $conn->error);

    header('Location: list.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Trainer | Elite Gym</title>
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
        max-width: 650px;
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

    .form-control {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(34, 211, 238, 0.3) !important;
        color: #ffffff !important;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 15px;
    }

    .form-control:focus {
        border-color: #22d3ee !important;
        box-shadow: 0 0 10px rgba(34, 211, 238, 0.5) !important;
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    /* NEON BUTTONS */
    .btn-success {
        background: linear-gradient(45deg, #22c55e, #16a34a);
        border: none;
        box-shadow: 0 0 12px rgba(34,197,94,0.7);
        border-radius: 20px;
        padding: 10px 25px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-success:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(34,197,94,0.9);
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
        <h3><i class="bi bi-person-plus-fill me-2"></i>Recruit New Trainer</h3>
        <p class="text-secondary small">TRAINER ONBOARDING // KEN FITNESS CLUB</p>
    </div>

    <div class="card p-5">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" placeholder="Enter first name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" placeholder="Enter last name" class="form-control" required>
                </div>
            </div>

            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" placeholder="e.g. Bodybuilding, Yoga, CrossFit" class="form-control" required>

            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" placeholder="+91 XXXXX XXXXX" class="form-control" required>

            <label class="form-label">Email Address</label>
            <input type="email" name="email" placeholder="trainer@kenfitness.com" class="form-control" required>

            <div class="d-flex justify-content-between mt-4">
                <a href="list.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </a>
                <button type="submit" name="submit" class="btn btn-success">
                    Register Trainer <i class="bi bi-check-lg ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>