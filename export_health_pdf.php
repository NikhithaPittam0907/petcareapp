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
SELECT p.name, h.vaccination_date, h.next_checkup, h.medical_history
FROM health_records h
JOIN pets p ON h.pet_id = p.pet_id
WHERE p.user_id = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Health Report</title>
<style>
body{font-family:Segoe UI}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #333;padding:8px;text-align:center}
th{background:#eee}
</style>
</head>

<body onload="window.print()">
<h2 align="center">Pet Health Report</h2>

<table>
<tr>
<th>Pet</th><th>Vaccination</th><th>Next Checkup</th><th>Medical History</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['vaccination_date']; ?></td>
<td><?php echo $row['next_checkup']; ?></td>
<td><?php echo $row['medical_history']; ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
