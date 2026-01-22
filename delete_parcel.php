<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$parcel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

if ($parcel_id > 0) {
    $stmt = $pdo->prepare("DELETE FROM parcels WHERE parcel_id = ? AND user_id = ?");
    $stmt->execute([$parcel_id, $user_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = "Parcel deleted successfully.";
    } else {
        $_SESSION['error'] = "Parcel not found or not yours.";
    }
} else {
    $_SESSION['error'] = "Invalid request.";
}

header("Location: my_parcels.php");
exit;
?>