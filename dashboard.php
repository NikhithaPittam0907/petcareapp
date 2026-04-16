<?php
include("db/config.php");

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['access_token']) ||
    !isset($_GET['token']) ||
    $_GET['token'] !== $_SESSION['access_token']
) {
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$user_id = $_SESSION['user_id'];
$token = $_SESSION['access_token'];

$petCount = $conn->query("SELECT COUNT(*) AS total FROM pets WHERE user_id=$user_id")->fetch_assoc()['total'];

$vaccineCount = $conn->query("
    SELECT COUNT(*) AS due
    FROM health_records h
    JOIN pets p ON h.pet_id = p.pet_id
    WHERE p.user_id=$user_id AND h.next_checkup <= CURDATE()
")->fetch_assoc()['due'];

$activityCount = $conn->query("
    SELECT COUNT(*) AS total
    FROM activity_logs a
    JOIN pets p ON a.pet_id = p.pet_id
    WHERE p.user_id=$user_id
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Care Dashboard</title>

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
        header h2 {
            margin: 0;
        }
        .container {
            padding: 30px;
        }
        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            flex: 1;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            margin-bottom: 10px;
            color: #555;
        }
        .card h1 {
            margin: 0;
            color: #4364f7;
        }
        .nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .nav a {
            background: white;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .nav a:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .logout {
            margin-top: 30px;
            text-align: center;
        }
        .logout a {
            color: #d9534f;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
    <p>Digital Pet Care & Health Tracker Portal</p>
</header>

<div class="container">

    <div class="cards">
        <div class="card">
            <h3>Total Pets</h3>
            <h1><?php echo $petCount; ?></h1>
        </div>
        <div class="card">
            <h3>Vaccinations Due</h3>
            <h1><?php echo $vaccineCount; ?></h1>
        </div>
        <div class="card">
            <h3>Activity Logs</h3>
            <h1><?php echo $activityCount; ?></h1>
        </div>
    </div>

    <div class="nav">
        <a href="modules/pet/view_pet.php?token=<?php echo $token; ?>">Pet Profiles</a>
        <a href="modules/health/add_health.php?token=<?php echo $token; ?>">Health Records</a>
        <a href="modules/health/vaccination.php?token=<?php echo $token; ?>">Vaccination Schedule</a>
        <a href="modules/activity/log_activity.php?token=<?php echo $token; ?>">Log Activity</a>
        <a href="modules/activity/analytics.php?token=<?php echo $token; ?>">Activity Analytics</a>
		<a href="modules/activity/activity_charts.php?token=<?php echo $token; ?>">Activity Charts</a>
		<a href="modules/health/health_charts.php?token=<?php echo $token; ?>">Health Analytics</a>
    </div>

    <div class="logout">
        <a href="auth/logout.php">Logout</a>
    </div>

</div>

</body>
</html>
