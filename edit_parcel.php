<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$parcel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM parcels WHERE parcel_id = ? AND user_id = ?");
$stmt->execute([$parcel_id, $user_id]);
$parcel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$parcel) {
    $_SESSION['error'] = "Parcel not found or you don't own it.";
    header("Location: my_parcels.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = trim($_POST['sender_name']);
    $sender_phone = trim($_POST['sender_phone']);
    $receiver_name = trim($_POST['receiver_name']);
    $receiver_phone = trim($_POST['receiver_phone']);
    $pickup_location = trim($_POST['pickup_location']);
    $destination = trim($_POST['destination']);
    $parcel_description = trim($_POST['parcel_description']);
    $status = $_POST['status'];

    if (empty($sender_name) || empty($sender_phone) || empty($receiver_name) || empty($receiver_phone) ||
        empty($pickup_location) || empty($destination) || empty($parcel_description) || empty($status)) {
        $error = "All fields are required. Please fill everything.";
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE parcels SET 
                    sender_name = ?, sender_phone = ?, receiver_name = ?, receiver_phone = ?, 
                    pickup_location = ?, destination = ?, parcel_description = ?, status = ?
                WHERE parcel_id = ? AND user_id = ?
            ");
            $update->execute([
                $sender_name, $sender_phone, $receiver_name, $receiver_phone,
                $pickup_location, $destination, $parcel_description, $status,
                $parcel_id, $user_id
            ]);

            $success = "Parcel updated successfully!";
            $stmt->execute([$parcel_id, $user_id]); // refresh data
            $parcel = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniParcel - Edit Parcel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar (same modern one) -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-box-open me-2"></i> UniParcel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="nav-link text-white"><i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </li>
                <li class="nav-item"><a class="nav-link text-white" href="submit_parcel.php"><i class="fas fa-plus-circle me-1"></i> New Parcel</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="my_parcels.php"><i class="fas fa-list me-1"></i> My Parcels</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="profile.php"><i class="fas fa-user-edit me-1"></i> Profile</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <div class="card p-5 shadow-lg">
        <h2 class="text-center mb-4 text-primary">Edit Parcel Request</h2>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" id="editForm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sender Name</label>
                    <input type="text" class="form-control" name="sender_name" value="<?php echo htmlspecialchars($parcel['sender_name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sender Phone</label>
                    <input type="text" class="form-control" name="sender_phone" value="<?php echo htmlspecialchars($parcel['sender_phone']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Receiver Name</label>
                    <input type="text" class="form-control" name="receiver_name" value="<?php echo htmlspecialchars($parcel['receiver_name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Receiver Phone</label>
                    <input type="text" class="form-control" name="receiver_phone" value="<?php echo htmlspecialchars($parcel['receiver_phone']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Pickup Location</label>
                    <input type="text" class="form-control" name="pickup_location" value="<?php echo htmlspecialchars($parcel['pickup_location']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Destination</label>
                    <input type="text" class="form-control" name="destination" value="<?php echo htmlspecialchars($parcel['destination']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Parcel Description</label>
                    <textarea class="form-control" name="parcel_description" rows="3" required><?php echo htmlspecialchars($parcel['parcel_description']); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="Pending" <?php if($parcel['status']=='Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Received" <?php if($parcel['status']=='Received') echo 'selected'; ?>>Received</option>
                        <option value="Ready for Pickup" <?php if($parcel['status']=='Ready for Pickup') echo 'selected'; ?>>Ready for Pickup</option>
                        <option value="Picked Up" <?php if($parcel['status']=='Picked Up') echo 'selected'; ?>>Picked Up</option>
                    </select>
                </div>
            </div>
            <div id="loading" class="text-center mt-4" style="display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Updating parcel...</p>
            </div>
            <button type="submit" class="btn btn-gradient btn-lg w-100 mt-4" id="submitBtn">Update Parcel</button>
        </form>
    </div>
</div>

<footer class="footer">
    <p>© <?php echo date('Y'); ?> UniParcel • All rights reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('editForm').addEventListener('submit', function(e) {
    document.getElementById('loading').style.display = 'block';
    document.getElementById('submitBtn').disabled = true;

    const fields = ['sender_name', 'sender_phone', 'receiver_name', 'receiver_phone', 'pickup_location', 'destination', 'parcel_description'];
    let valid = true;

    // 1. Required
    for (let id of fields) {
        if (!document.getElementById(id).value.trim()) {
            alert('All fields are required!');
            valid = false;
            break;
        }
    }

    // 2. Phone format
    const phoneRegex = /^\+?6?01[0-9]{8,9}$/;
    if (!phoneRegex.test(document.getElementById('sender_phone').value.trim()) ||
        !phoneRegex.test(document.getElementById('receiver_phone').value.trim())) {
        alert('Invalid phone format! Use e.g. 60123456789');
        valid = false;
    }

    // 3. Name chars
    const nameRegex = /^[a-zA-Z\s]+$/;
    if (!nameRegex.test(document.getElementById('sender_name').value.trim()) ||
        !nameRegex.test(document.getElementById('receiver_name').value.trim())) {
        alert('Names can only contain letters and spaces!');
        valid = false;
    }

    // 4. Description length
    const desc = document.getElementById('parcel_description').value.trim();
    if (desc.length < 10 || desc.length > 500) {
        alert('Description must be 10–500 characters!');
        valid = false;
    }

    // 5. No script tags
    if (desc.includes('<script') || desc.includes('</script>')) {
        alert('Invalid characters in description!');
        valid = false;
    }

    if (!valid) {
        document.getElementById('loading').style.display = 'none';
        document.getElementById('submitBtn').disabled = false;
        e.preventDefault();
    }
});
</script>
</body>
</html>