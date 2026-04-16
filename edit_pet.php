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

$id = $_GET['id'];
$token = $_SESSION['access_token'];

$result = $conn->query("SELECT * FROM pets WHERE pet_id=$id");
$pet = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $breed = $_POST['breed'];
    $weight = $_POST['weight'];

    $conn->query(
        "UPDATE pets SET name='$name', age=$age, breed='$breed', weight=$weight WHERE pet_id=$id"
    );

    header("Location: view_pet.php?token=".$token);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pet</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;width:420px;margin:40px auto;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
label{font-weight:600;color:#555}
input{width:100%;padding:12px;margin:10px 0 18px;border-radius:6px;border:1px solid #ccc}
button{width:100%;padding:12px;background:#4364f7;color:#fff;border:none;border-radius:6px}
a{text-decoration:none;color:#4364f7;font-weight:600}
</style>
</head>

<body>
<header>
    <h2>Edit Pet</h2>
    <p>Update pet information</p>
</header>

<div class="card">
<form method="post">
    <label>Pet Name</label>
    <input type="text" name="name" value="<?php echo $pet['name']; ?>" required>

    <label>Age</label>
    <input type="number" name="age" value="<?php echo $pet['age']; ?>" required>

    <label>Breed</label>
    <input type="text" name="breed" value="<?php echo $pet['breed']; ?>" required>

    <label>Weight</label>
    <input type="number" step="0.1" name="weight" value="<?php echo $pet['weight']; ?>" required>

    <button name="update">Update Pet</button>
</form>
<br>
<center><a href="view_pet.php?token=<?php echo $token; ?>">← Back</a></center>
</div>
</body>
</html>
