<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current user data
$stmt = $pdo->prepare("SELECT username, email, phone FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($new_password && $new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        try {
            $updates = [];
            $params = [];

            if ($new_email !== $user['email']) {
                $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND user_id != ?");
                $check->execute([$new_email, $user_id]);
                if ($check->fetchColumn() > 0) {
                    $error = "Email already taken.";
                } else {
                    $updates[] = "email = ?";
                    $params[] = $new_email;
                }
            }

            if ($new_phone !== ($user['phone'] ?? '')) {
                $updates[] = "phone = ?";
                $params[] = $new_phone;
            }

            if ($new_password) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $updates[] = "password = ?";
                $params[] = $hashed;
            }

            if (empty($error) && !empty($updates)) {
                $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE user_id = ?";
                $params[] = $user_id;
                $updateStmt = $pdo->prepare($sql);
                $updateStmt->execute($params);

                $success = "Profile updated successfully!";
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            $error = "Update failed: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniParcel - Account Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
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
        <div class="col-md-8 col-lg-6">
            <div class="card p-5 shadow-lg">
                <h2 class="text-center mb-4 text-primary">Account Settings</h2>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" id="profileForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username (cannot change)</label>
                        <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="e.g. 60123456789">
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Change Password (optional)</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold">New Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Leave blank if not changing">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Confirm New Password</label>
                        <input type="password" class="form-control" name="confirm_password" placeholder="Confirm new password">
                    </div>

                    <div id="loading" class="text-center mt-3" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Updating profile...</p>
                    </div>

                    <button type="submit" class="btn btn-gradient btn-lg w-100 mt-3" id="submitBtn">Update Profile</button>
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
// Profile form validation + loading spinner
document.getElementById('profileForm').addEventListener('submit', function(e) {
    document.getElementById('loading').style.display = 'block';
    document.getElementById('submitBtn').disabled = true;

    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;

    let valid = true;

    // 1. Required (email)
    if (!email) {
        alert('Email is required!');
        valid = false;
    }

    // 2. Valid email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address!');
        valid = false;
    }

    // 3. Password match (if changing)
    if (password && password !== confirm) {
        alert('Passwords do not match!');
        valid = false;
    }

    // 4. Password min length (if changing)
    if (password && password.length < 6) {
        alert('Password must be at least 6 characters long!');
        valid = false;
    }

    // 5. Phone format (if filled)
    if (phone && !/^\+?6?01[0-9]{8,9}$/.test(phone)) {
        alert('Invalid phone format! Use e.g. 60123456789');
        valid = false;
    }

    // 6. No special chars in phone (extra)
    const phoneChars = /^[0-9+]+$/;
    if (phone && !phoneChars.test(phone)) {
        alert('Phone can only contain numbers and +!');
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