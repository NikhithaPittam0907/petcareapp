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
header('Content-Disposition: attachment; filename="health_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['Pet Name', 'Vaccination Date', 'Next Checkup', 'Medical History']);

$result = $conn->query("
SELECT p.name, h.vaccination_date, h.next_checkup, h.medical_history
FROM health_records h
JOIN pets p ON h.pet_id = p.pet_id
WHERE p.user_id = $user_id
");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
