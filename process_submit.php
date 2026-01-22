<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $sender_name = trim($_POST['sender_name']);
    $sender_phone = trim($_POST['sender_phone']);
    $receiver_name = trim($_POST['receiver_name']);
    $receiver_phone = trim($_POST['receiver_phone']);
    $pickup = trim($_POST['pickup_location']);
    $destination = trim($_POST['destination']);
    $description = trim($_POST['parcel_description']);

    // Simple server-side check
    if (empty($sender_name) || empty($sender_phone) || empty($receiver_name) || empty($receiver_phone) || empty($pickup) || empty($destination) || empty($description)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: submit_parcel.php");
        exit;
    }

    // Generate unique tracking number (e.g., UNIP + random 6 digits)
    $tracking = 'UNIP' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

    // Check if tracking exists (rare but safe)
    $check = $pdo->prepare("SELECT COUNT(*) FROM parcels WHERE tracking_number = ?");
    $check->execute([$tracking]);
    while ($check->fetchColumn() > 0) {
        $tracking = 'UNIP' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $check->execute([$tracking]);
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO parcels (user_id, tracking_number, sender_name, sender_phone, receiver_name, receiver_phone, pickup_location, destination, parcel_description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $tracking, $sender_name, $sender_phone, $receiver_name, $receiver_phone, $pickup, $destination, $description]);

        $_SESSION['success'] = "Parcel request submitted! Tracking number: <strong>$tracking</strong>";
        header("Location: my_parcels.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error submitting: " . $e->getMessage();
        header("Location: submit_parcel.php");
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>