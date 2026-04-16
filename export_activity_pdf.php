<?php
include("../db/config.php");

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['access_token']) ||
    !isset($_GET['token']) ||
    $_GET['token'] !== $_SESSION['access_token']
) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT p.name, a.activity_date, a.steps, a.playtime, a.food_intake, a.weight
FROM activity_logs a
JOIN pets p ON a.pet_id = p.pet_id
WHERE p.user_id = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Activity Report</title>
<style>
body{font-family:Segoe UI}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #333;padding:8px;text-align:center}
th{background:#eee}
</style>
</head>

<body onload="window.print()">
<h2 align="center">Pet Activity Report</h2>

<table>
<tr>
<th>Pet</th><th>Date</th><th>Steps</th><th>Playtime</th><th>Food</th><th>Weight</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['activity_date']; ?></td>
<td><?php echo $row['steps']; ?></td>
<td><?php echo $row['playtime']; ?></td>
<td><?php echo $row['food_intake']; ?></td>
<td><?php echo $row['weight']; ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
