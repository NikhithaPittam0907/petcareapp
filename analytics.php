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

$result = $conn->query("
SELECT p.name, a.steps, a.playtime, a.food_intake, a.weight, a.activity_date
FROM activity_logs a
JOIN pets p ON a.pet_id = p.pet_id
WHERE p.user_id = $user_id
ORDER BY a.activity_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Activity Analytics</title>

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
        padding: 30px;
    }
    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    h2 {
        margin-top: 0;
        color: #333;
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }
    th {
        background: #f1f3f7;
        color: #444;
    }
    tr:hover {
        background: #f9fafc;
    }
    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .low {
        background: #f8d7da;
        color: #842029;
    }
    .normal {
        background: #d1e7dd;
        color: #0f5132;
    }
    .back {
        margin-top: 20px;
        text-align: center;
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
    <h2>Activity Analytics</h2>
    <p>Monitor activity levels and health patterns</p>
</header>

<div class="container">
    <div class="card">
        <h2>Pet Activity Summary</h2>

        <?php if ($result && $result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Pet Name</th>
                <th>Date</th>
                <th>Steps</th>
                <th>Playtime (min)</th>
                <th>Food Intake</th>
                <th>Weight (kg)</th>
                <th>Status</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['activity_date']; ?></td>
                <td><?php echo $row['steps']; ?></td>
                <td><?php echo $row['playtime']; ?></td>
                <td><?php echo $row['food_intake']; ?></td>
                <td><?php echo $row['weight']; ?></td>
                <td>
                    <?php
                        if ($row['steps'] < 1000) {
                            echo "<span class='status low'>Low Activity</span>";
                        } else {
                            echo "<span class='status normal'>Normal</span>";
                        }
                    ?>
                </td>
            </tr>
            <?php } ?>

        </table>

<div style="margin-top:25px;text-align:center">
    <a href="../../exports/export_activity_csv.php?token=<?php echo $token; ?>"
       style="margin:8px;padding:10px 16px;background:#198754;color:#fff;text-decoration:none;border-radius:6px">
       Download Activity CSV
    </a>

    <a href="../../exports/export_activity_pdf.php?token=<?php echo $token; ?>"
       style="margin:8px;padding:10px 16px;background:#dc3545;color:#fff;text-decoration:none;border-radius:6px">
       Download Activity PDF
    </a>
</div>

<?php } else { ?>
    <p style="text-align:center">No activity records available.</p>
<?php } ?>

<div style="margin-top:30px;text-align:center">
    <a href="../../dashboard.php?token=<?php echo $token; ?>"
       style="text-decoration:none;color:#4364f7;font-weight:600">
       ← Back to Dashboard
    </a>
</div>

    </div>
</div>

</body>
</html>
