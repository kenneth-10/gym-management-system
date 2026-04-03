<?php
include('../config.php');

/* -------------------------
   1. Get class ID
-------------------------- */
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = intval($_GET['id']);

/* -------------------------
   2. Fetch class details
-------------------------- */
$classResult = $conn->query("SELECT * FROM Classes WHERE class_id = $id");
if ($classResult->num_rows == 0) {
    header("Location: list.php");
    exit;
}
$class = $classResult->fetch_assoc();

/* -------------------------
   3. Fetch trainers for dropdown
-------------------------- */
$trainers = $conn->query("
    SELECT trainer_id, first_name, last_name 
    FROM Trainers
");

/* -------------------------
   4. Update class
-------------------------- */
if (isset($_POST['update'])) {

    $class_name       = $_POST['class_name'];
    $trainer_id       = $_POST['trainer_id'];
    $schedule_time    = $_POST['schedule_time'];
    $duration_minutes = $_POST['duration_minutes'];

    $sql = "
        UPDATE Classes SET
            class_name = '$class_name',
            trainer_id = $trainer_id,
            schedule_time = '$schedule_time',
            duration_minutes = $duration_minutes
        WHERE class_id = $id
    ";

    $conn->query($sql);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Class | Elite Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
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

    option {
        background-color: #020617;
        color: white;
    }

    .btn-primary {
        background: linear-gradient(45deg, #00f2ff, #0072ff);
        border: none;
        box-shadow: 0 0 15px rgba(0, 242, 255, 0.6);
        border-radius: 20px;
        padding: 12px 25px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-primary:hover {
        transform: scale(1.02);
        box-shadow: 0 0 25px rgba(0, 242, 255, 0.9);
        background: linear-gradient(45deg, #0072ff, #00f2ff);
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid #6c757d;
        border-radius: 20px;
        padding: 10px 25px;
        color: #fff;
        text-decoration: none;
        display: inline-block;
        text-align: center;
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
        <h3><i class="bi bi-pencil-square me-2"></i>Edit Class Session</h3>
        <p class="text-secondary small">MODIFICATION TERMINAL // KEN FITNESS CLUB</p>
    </div>

    <div class="card p-5">
        <form method="post">

            <label class="form-label">Class Name</label>
            <input type="text"
                   name="class_name"
                   value="<?php echo htmlspecialchars($class['class_name']); ?>"
                   class="form-control mb-4"
                   required>

            <label class="form-label">Assigned Trainer</label>
            <select name="trainer_id" class="form-select mb-4" required>
                <option value="">Select Trainer</option>
                <?php while ($t = $trainers->fetch_assoc()) { ?>
                    <option value="<?php echo $t['trainer_id']; ?>"
                        <?php if ($t['trainer_id'] == $class['trainer_id']) echo 'selected'; ?>>
                        <?php echo $t['first_name'] . " " . $t['last_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <label class="form-label">Schedule Time</label>
            <input type="text"
                   name="schedule_time"
                   value="<?php echo htmlspecialchars($class['schedule_time']); ?>"
                   class="form-control mb-4"
                   placeholder="Eg: Monday 6:00 PM"
                   required>

            <label class="form-label">Duration (minutes)</label>
            <input type="number"
                   name="duration_minutes"
                   value="<?php echo $class['duration_minutes']; ?>"
                   class="form-control mb-5"
                   required>

            <div class="row g-2">
                <div class="col-md-8">
                    <button name="update" class="btn btn-primary w-100">
                        Update Class <i class="bi bi-arrow-repeat ms-2"></i>
                    </button>
                </div>
                <div class="col-md-4">
                    <a href="list.php" class="btn btn-secondary w-100">
                        Cancel
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>