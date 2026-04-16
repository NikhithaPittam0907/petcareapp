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
SELECT p.name, h.vaccination_date, h.next_checkup
FROM health_records h
JOIN pets p ON h.pet_id = p.pet_id
WHERE p.user_id = $user_id
ORDER BY h.next_checkup ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vaccination Records</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;margin:40px;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;text-align:center;border-bottom:1px solid #ddd}
th{background:#f1f3f7}
a{text-decoration:none;color:#4364f7;font-weight:600}
</style>
</head>

<body>
<header>
    <h2>Vaccination Schedule</h2>
    <p>Upcoming vaccinations & checkups</p>
</header>

<div class="card">
<?php if ($result && $result->num_rows > 0) { ?>
<table>
<tr>
    <th>Pet Name</th>
    <th>Vaccination Date</th>
    <th>Next Checkup</th>
</tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['vaccination_date']; ?></td>
    <td><?php echo $row['next_checkup']; ?></td>
</tr>
<?php } ?>
</table>
<?php } else { ?>
<p>No health records available.</p>
<?php } ?>

<br>
<center><a href="../../dashboard.php?token=<?php echo $token; ?>">← Back</a></center>
</div>
</body>
</html>
