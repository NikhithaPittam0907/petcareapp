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

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="activity_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['Pet Name', 'Date', 'Steps', 'Playtime', 'Food Intake', 'Weight']);

$result = $conn->query("
SELECT p.name, a.activity_date, a.steps, a.playtime, a.food_intake, a.weight
FROM activity_logs a
JOIN pets p ON a.pet_id = p.pet_id
WHERE p.user_id = $user_id
");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
