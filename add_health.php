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
    $vaccination_date = $_POST['vaccination_date'];
    $next_checkup = $_POST['next_checkup'];
    $medical_history = $_POST['medical_history'];

    $conn->query(
        "INSERT INTO health_records (pet_id, vaccination_date, medical_history, next_checkup)
         VALUES ($pet_id,'$vaccination_date','$medical_history','$next_checkup')"
    );

    header("Location: vaccination.php?token=".$token);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Health Record</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;width:440px;margin:40px auto;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
label{font-weight:600;color:#555}
input,select,textarea{width:100%;padding:12px;margin:10px 0 18px;border-radius:6px;border:1px solid #ccc}
textarea{resize:none;height:100px}
button{width:100%;padding:12px;background:#4364f7;color:#fff;border:none;border-radius:6px}
a{text-decoration:none;color:#4364f7;font-weight:600}
</style>
</head>

<body>
<header>
    <h2>Add Health Record</h2>
    <p>Vaccination & medical details</p>
</header>

<div class="card">
<form method="post">
    <label>Pet Name</label>
    <select name="pet_id" required>
        <option value="">Select Pet</option>
        <?php while ($p = $pets->fetch_assoc()) { ?>
        <option value="<?php echo $p['pet_id']; ?>"><?php echo $p['name']; ?></option>
        <?php } ?>
    </select>

    <label>Vaccination Date</label>
    <input type="date" name="vaccination_date" required>

    <label>Next Checkup Date</label>
    <input type="date" name="next_checkup" required>

    <label>Medical History</label>
    <textarea name="medical_history" required></textarea>

    <button name="save">Save Record</button>
</form>
<br>
<center><a href="../../dashboard.php?token=<?php echo $token; ?>">← Back</a></center>
</div>
</body>
</html>
