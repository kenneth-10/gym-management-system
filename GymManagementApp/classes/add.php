<?php
include('../config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Only run this code if form is submitted
if(isset($_POST['submit'])){
    $class_name = $_POST['class_name'];
    $trainer_id = $_POST['trainer_id'];
    $schedule_time = $_POST['schedule_time'];
    $duration_minutes = $_POST['duration_minutes'];

    // Convert datetime-local to MySQL format
    $schedule_time = str_replace("T", " ", $schedule_time);

    $sql = "INSERT INTO Classes (class_name, trainer_id, schedule_time, duration_minutes)
            VALUES ('$class_name', $trainer_id, '$schedule_time', $duration_minutes)";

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
    <title>Add Class | Elite Gym</title>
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

    .form-control, .form-select {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(34, 211, 238, 0.3) !important;
        color: #ffffff !important;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #22d3ee !important;
        box-shadow: 0 0 10px rgba(34, 211, 238, 0.5) !important;
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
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
        <h3><i class="bi bi-calendar-plus me-2"></i>Schedule New Class</h3>
        <p class="text-secondary small">OPERATIONS TERMINAL // KEN FITNESS CLUB</p>
    </div>

    <div class="card p-5">
        <form method="POST">
            <label class="form-label">Class Name</label>
            <input type="text" name="class_name" placeholder="e.g. Morning HIIT, Power Yoga" class="form-control" required>

            <label class="form-label">Assign Trainer</label>
            <select name="trainer_id" class="form-select" required>
                <option value="">Select an instructor...</option>
                <?php
                $trainers = $conn->query("SELECT * FROM Trainers");
                while($t = $trainers->fetch_assoc()){
                    echo "<option value='{$t['trainer_id']}'>{$t['first_name']} {$t['last_name']}</option>";
                }
                ?>
            </select>

            <label class="form-label">Schedule Time</label>
            <input type="text" name="schedule_time" placeholder="e.g. Mon-Wed-Fri 08:00 AM" class="form-control" required>

            <label class="form-label">Duration (Minutes)</label>
            <input type="number" name="duration_minutes" placeholder="e.g. 60" class="form-control" required>

            <div class="d-flex justify-content-between mt-4">
                <a href="list.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </a>
                <button type="submit" name="submit" class="btn btn-success">
                    Confirm Class <i class="bi bi-check-lg ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>