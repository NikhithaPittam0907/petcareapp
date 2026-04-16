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

$user_id = $_SESSION['user_id'];
$token = $_SESSION['access_token'];

$data = $conn->query("
SELECT a.activity_date, a.steps, a.playtime
FROM activity_logs a
JOIN pets p ON a.pet_id = p.pet_id
WHERE p.user_id = $user_id
ORDER BY a.activity_date
");

$dates = [];
$steps = [];
$playtime = [];

while ($row = $data->fetch_assoc()) {
    $dates[] = $row['activity_date'];
    $steps[] = $row['steps'];
    $playtime[] = $row['playtime'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Activity Charts</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;margin:40px;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
</style>
</head>

<body>
<header>
    <h2>Activity Analytics Charts</h2>
    <p>Steps & playtime trends</p>
</header>

<div class="card">
    <canvas id="activityChart"></canvas>
</div>

<center><a href="../../dashboard.php?token=<?php echo $token; ?>">← Back to Dashboard</a></center>

<script>
const ctx = document.getElementById('activityChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'Steps',
                data: <?php echo json_encode($steps); ?>
            },
            {
                label: 'Playtime (minutes)',
                data: <?php echo json_encode($playtime); ?>
            }
        ]
    }
});
</script>

</body>
</html>
