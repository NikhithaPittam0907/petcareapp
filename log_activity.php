<?php
include("../../db/config.php");

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['access_token']) ||
    !isset($_GET['token']) ||
    $_GET['token'] !== $_SESSION['access_token']
) {
    header("Location: ../../index.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$user_id = $_SESSION['user_id'];
$token = $_SESSION['access_token'];

$pets = $conn->query("SELECT pet_id, name FROM pets WHERE user_id=$user_id");

if (isset($_POST['save'])) {
    $pet_id = $_POST['pet_id'];
    $steps = $_POST['steps'];
    $playtime = $_POST['playtime'];
    $food = $_POST['food'];
    $weight = $_POST['weight'];
    $date = $_POST['date'];

    $conn->query(
        "INSERT INTO activity_logs (pet_id, steps, playtime, food_intake, weight, activity_date)
         VALUES ($pet_id, $steps, $playtime, '$food', $weight, '$date')"
    );

    header("Location: analytics.php?token=".$token);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Log Activity</title>

<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f4f6f9;
    }
    header {
        background: linear-gradient(120deg, #4364f7, #6fb1fc);
        color: white;
        padding: 20px;
        text-align: center;
    }
    .container {
        display: flex;
        justify-content: center;
        padding: 40px;
    }
    .card {
        background: white;
        width: 420px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .card h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }
    label {
        font-weight: 600;
        font-size: 14px;
        color: #555;
    }
    select, input {
        width: 100%;
        padding: 12px;
        margin: 8px 0 18px 0;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #4364f7;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
    }
    button:hover {
        background: #364fd8;
    }
    .back {
        text-align: center;
        margin-top: 15px;
    }
    .back a {
        text-decoration: none;
        color: #4364f7;
        font-weight: 600;
    }
</style>
</head>

<body>

<header>
    <h2>Activity Logging</h2>
    <p>Track your pet’s daily activity and nutrition</p>
</header>

<div class="container">
    <div class="card">
        <h2>Log Activity</h2>

        <form method="post">
            <label>Pet Name</label>
            <select name="pet_id" required>
                <option value="">Select Pet</option>
                <?php while ($p = $pets->fetch_assoc()) { ?>
                    <option value="<?php echo $p['pet_id']; ?>">
                        <?php echo $p['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Steps</label>
            <input type="number" name="steps" required placeholder="Enter steps count">

            <label>Playtime (minutes)</label>
            <input type="number" name="playtime" required placeholder="Enter playtime">

            <label>Food Intake</label>
            <input type="text" name="food" required placeholder="Eg: Dry food, Wet food">

            <label>Weight (kg)</label>
            <input type="number" step="0.1" name="weight" required placeholder="Enter weight">

            <label>Date</label>
            <input type="date" name="date" required>

            <button type="submit" name="save">Save Activity</button>
        </form>

        <div class="back">
            <a href="../../dashboard.php?token=<?php echo $token; ?>">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
