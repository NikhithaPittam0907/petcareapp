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

$completed = 0;
$due = 0;
$overdue = 0;

$result = $conn->query("
SELECT next_checkup
FROM health_records h
JOIN pets p ON h.pet_id = p.pet_id
WHERE p.user_id = $user_id
");

$today = date("Y-m-d");

while ($row = $result->fetch_assoc()) {
    if ($row['next_checkup'] > $today) {
        $completed++;
    } elseif ($row['next_checkup'] == $today) {
        $due++;
    } else {
        $overdue++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Health Analytics</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Segoe UI, Arial, sans-serif;
    background:#f4f6f9
}
header{
    background:linear-gradient(120deg,#4364f7,#6fb1fc);
    color:#fff;
    padding:20px;
    text-align:center
}
.container{
    display:flex;
    justify-content:center;
    padding:40px
}
.card{
    background:#fff;
    width:450px;
    padding:30px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
    text-align:center
}
.back{
    margin-top:20px
}
.back a{
    text-decoration:none;
    color:#4364f7;
    font-weight:600
}
</style>
</head>

<body>

<header>
    <h2>Health Records Analytics</h2>
    <p>Vaccination & Checkup Status</p>
</header>

<div class="container">
    <div class="card">
        <canvas id="healthPie"></canvas>

        <div class="back">
            <a href="../../dashboard.php?token=<?php echo $token; ?>">← Back to Dashboard</a>
        </div>
    </div>
</div>

<script>
const data = {
    labels: ['Vaccination Completed', 'Checkup Due Today', 'Overdue'],
    datasets: [{
        data: [
            <?php echo $completed; ?>,
            <?php echo $due; ?>,
            <?php echo $overdue; ?>
        ],
        backgroundColor: [
            '#198754',
            '#ffc107',
            '#dc3545'
        ],
        borderWidth: 1,
        hoverOffset: 15
    }]
};

new Chart(document.getElementById('healthPie'), {
    type: 'pie',
    data: data,
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let total = context.dataset.data.reduce((a, b) => a + b, 0);
                        let value = context.raw;
                        let percent = ((value / total) * 100).toFixed(1);
                        return value + ' records (' + percent + '%)';
                    }
                }
            }
        },
        animation: {
            animateScale: true,
            animateRotate: true
        }
    }
});
</script>

</body>
</html>
