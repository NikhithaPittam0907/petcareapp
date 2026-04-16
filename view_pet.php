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

$result = $conn->query("SELECT * FROM pets WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pet Profiles</title>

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
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .top-bar a {
        background: #4364f7;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }
    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .card h3 {
        margin-top: 0;
        color: #333;
    }
    .info {
        font-size: 14px;
        color: #555;
        margin: 6px 0;
    }
    .actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }
    .actions a {
        flex: 1;
        text-align: center;
        padding: 8px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        color: white;
    }
    .edit {
        background: #0d6efd;
    }
    .delete {
        background: #dc3545;
    }
    .back {
        text-align: center;
        margin-top: 30px;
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
    <h2>Pet Profiles</h2>
    <p>Manage your pets and their basic details</p>
</header>

<div class="container">

    <div class="top-bar">
        <h3>Your Pets</h3>
        <a href="add_pet.php?token=<?php echo $token; ?>">+ Add Pet</a>
    </div>

    <div class="grid">
        <?php if ($result && $result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="card">
                    <h3><?php echo $row['name']; ?></h3>
                    <div class="info"><strong>Age:</strong> <?php echo $row['age']; ?> years</div>
                    <div class="info"><strong>Breed:</strong> <?php echo $row['breed']; ?></div>
                    <div class="info"><strong>Weight:</strong> <?php echo $row['weight']; ?> kg</div>

                    <div class="actions">
                        <a class="edit" href="edit_pet.php?id=<?php echo $row['pet_id']; ?>&token=<?php echo $token; ?>">Edit</a>
                        <a class="delete" href="delete_pet.php?id=<?php echo $row['pet_id']; ?>&token=<?php echo $token; ?>" onclick="return confirm('Delete this pet?')">Delete</a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>No pets added yet.</p>
        <?php } ?>
    </div>

    <div class="back">
        <a href="../../dashboard.php?token=<?php echo $token; ?>">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
