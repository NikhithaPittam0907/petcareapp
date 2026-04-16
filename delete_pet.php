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

$id = $_GET['id'];
$token = $_SESSION['access_token'];

$conn->query("DELETE FROM pets WHERE pet_id=$id");

header("Location: view_pet.php?token=".$token);
exit();
?>
