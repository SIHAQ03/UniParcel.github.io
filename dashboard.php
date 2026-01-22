<?php
session_start();
include 'includes/db_config.php';

// Logout timeout: 30 min inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniParcel - Dashboard</title>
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
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p class="lead text-muted">Your campus parcel delivery hub</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center p-5">
                <i class="fas fa-plus-circle fa-5x text-primary mb-4"></i>
                <h3>New Parcel Request</h3>
                <p class="text-muted">Submit your parcel for pickup</p>
                <a href="submit_parcel.php" class="btn btn-gradient btn-lg">Submit Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-5">
                <i class="fas fa-truck fa-5x text-success mb-4"></i>
                <h3>My Parcels</h3>
                <p class="text-muted">Track status & history</p>
                <a href="my_parcels.php" class="btn btn-success btn-lg">View All</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-5">
                <i class="fas fa-user-edit fa-5x text-info mb-4"></i>
                <h3>Account Settings</h3>
                <p class="text-muted">Update profile & password</p>
                <a href="profile.php" class="btn btn-info btn-lg text-white">Manage Profile</a>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white text-center">
                <div class="card-body">
                    <h2><?php echo $pdo->query("SELECT COUNT(*) FROM parcels WHERE user_id = $user_id")->fetchColumn(); ?></h2>
                    <p>Total Requests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white text-center">
                <div class="card-body">
                    <h2><?php echo $pdo->query("SELECT COUNT(*) FROM parcels WHERE user_id = $user_id AND status='Pending'")->fetchColumn(); ?></h2>
                    <p>Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white text-center">
                <div class="card-body">
                    <h2><?php echo $pdo->query("SELECT COUNT(*) FROM parcels WHERE user_id = $user_id AND status='Ready for Pickup'")->fetchColumn(); ?></h2>
                    <p>Ready</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white text-center">
                <div class="card-body">
                    <h2><?php echo $pdo->query("SELECT COUNT(*) FROM parcels WHERE user_id = $user_id AND status='Picked Up'")->fetchColumn(); ?></h2>
                    <p>Collected</p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p>© <?php echo date('Y'); ?> UniParcel • All rights reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>