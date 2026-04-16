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
SELECT p.name, h.medical_history
FROM health_records h
JOIN pets p ON h.pet_id = p.pet_id
WHERE p.user_id = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Medical History</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;margin:40px;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
.record{border-left:5px solid #4364f7;padding:15px;margin-bottom:20px;background:#f9fafc}
h3{margin-top:0}
a{text-decoration:none;color:#4364f7;font-weight:600}
</style>
</head>

<body>
<header>
    <h2>Medical History</h2>
    <p>Pet health background</p>
</header>

<div class="card">
<?php if ($result && $result->num_rows > 0) { ?>
<?php while ($row = $result->fetch_assoc()) { ?>
<div class="record">
    <h3><?php echo $row['name']; ?></h3>
    <p><?php echo $row['medical_history']; ?></p>
</div>
<?php } ?>
<?php } else { ?>
<p>No medical history available.</p>
<?php } ?>

<br>
<center><a href="../../dashboard.php?token=<?php echo $token; ?>">← Back</a></center>
</div>
</body>
</html>
