<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniParcel - Submit Parcel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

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
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-5 shadow-lg">
                <h2 class="text-center mb-4 text-primary">Submit New Parcel Request</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="process_submit.php" method="POST" id="parcelForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sender Name</label>
                            <input type="text" class="form-control" id="sender_name" name="sender_name" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sender Phone</label>
                            <input type="text" class="form-control" id="sender_phone" name="sender_phone" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Receiver Name</label>
                            <input type="text" class="form-control" id="receiver_name" name="receiver_name" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Receiver Phone</label>
                            <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Pickup Location</label>
                            <input type="text" class="form-control" name="pickup_location" required maxlength="150">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Destination</label>
                            <input type="text" class="form-control" name="destination" required maxlength="150">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Parcel Description</label>
                            <textarea class="form-control" id="parcel_description" name="parcel_description" rows="4" required maxlength="500"></textarea>
                        </div>
                    </div>
                    <div id="loading" class="text-center mt-3" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Submitting your request...</p>
                    </div>
                    <button type="submit" class="btn btn-gradient btn-lg w-100 mt-4" id="submitBtn">Submit Parcel Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p>© <?php echo date('Y'); ?> UniParcel • All rights reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('parcelForm').addEventListener('submit', function(e) {
    document.getElementById('loading').style.display = 'block';
    document.getElementById('submitBtn').disabled = true;

    const fields = ['sender_name', 'sender_phone', 'receiver_name', 'receiver_phone', 'pickup_location', 'destination', 'parcel_description'];
    let valid = true;

    // 1. Required fields
    for (let id of fields) {
        const el = document.getElementById(id);
        if (!el.value.trim()) {
            alert('All fields are required!');
            valid = false;
            break;
        }
    }

    // 2. Phone format (Malaysian)
    const phoneRegex = /^\+?6?01[0-9]{8,9}$/;
    if (!phoneRegex.test(document.getElementById('sender_phone').value.trim()) ||
        !phoneRegex.test(document.getElementById('receiver_phone').value.trim())) {
        alert('Invalid phone format! Use e.g. 60123456789');
        valid = false;
    }

    // 3. Names: letters & spaces only
    const nameRegex = /^[a-zA-Z\s]+$/;
    if (!nameRegex.test(document.getElementById('sender_name').value.trim()) ||
        !nameRegex.test(document.getElementById('receiver_name').value.trim())) {
        alert('Names can only contain letters and spaces!');
        valid = false;
    }

    // 4. Description min 10, max 500
    const desc = document.getElementById('parcel_description').value.trim();
    if (desc.length < 10) {
        alert('Description must be at least 10 characters!');
        valid = false;
    }

    // 5. No special chars in locations
    const locationRegex = /^[a-zA-Z0-9\s\-]+$/;
    if (!locationRegex.test(document.getElementById('pickup_location').value.trim()) ||
        !locationRegex.test(document.getElementById('destination').value.trim())) {
        alert('Locations can only contain letters, numbers, spaces, and hyphens!');
        valid = false;
    }

    // 6. Prevent script injection in description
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