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

// Get filters/sorting from GET
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_desc';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$where = "WHERE user_id = ?";
$params = [$user_id];

if ($search) {
    $where .= " AND (tracking_number LIKE ? OR status LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
}

if ($from_date) {
    $where .= " AND submitted_at >= ?";
    $params[] = $from_date . ' 00:00:00';
}

if ($to_date) {
    $where .= " AND submitted_at <= ?";
    $params[] = $to_date . ' 23:59:59';
}

// Sorting
$order_by = "ORDER BY ";
switch ($sort) {
    case 'date_asc': $order_by .= "submitted_at ASC"; break;
    case 'status_asc': $order_by .= "status ASC"; break;
    case 'status_desc': $order_by .= "status DESC"; break;
    default: $order_by .= "submitted_at DESC"; // newest first
}

$sql = "SELECT * FROM parcels $where $order_by";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$parcels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniParcel - My Parcels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Modern Navbar -->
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
                    <span class="nav-link text-white">
                        <i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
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
    <h2 class="text-center mb-4 text-primary">My Parcel Requests</h2>

    <!-- Filters & Sorting Form -->
    <form method="GET" class="mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Search tracking or status..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="date_desc" <?php if($sort == 'date_desc') echo 'selected'; ?>>Date (Newest first)</option>
                    <option value="date_asc" <?php if($sort == 'date_asc') echo 'selected'; ?>>Date (Oldest first)</option>
                    <option value="status_asc" <?php if($sort == 'status_asc') echo 'selected'; ?>>Status (A-Z)</option>
                    <option value="status_desc" <?php if($sort == 'status_desc') echo 'selected'; ?>>Status (Z-A)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-gradient w-100">Apply Filters</button>
            </div>
        </div>
    </form>

    <?php if ($parcels): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tracking</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parcels as $p): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($p['tracking_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($p['sender_name']); ?><br><small><?php echo htmlspecialchars($p['sender_phone']); ?></small></td>
                            <td><?php echo htmlspecialchars($p['receiver_name']); ?><br><small><?php echo htmlspecialchars($p['receiver_phone']); ?></small></td>
                            <td><?php echo htmlspecialchars($p['pickup_location']); ?> → <?php echo htmlspecialchars($p['destination']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $p['status'] == 'Pending' ? 'warning' : 
                                         ($p['status'] == 'Received' ? 'info' : 
                                         ($p['status'] == 'Ready for Pickup' ? 'success' : 'secondary')); ?>">
                                    <?php echo htmlspecialchars($p['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y H:i', strtotime($p['submitted_at'])); ?></td>
                            <td>
                                <a href="edit_parcel.php?id=<?php echo $p['parcel_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_parcel.php?id=<?php echo $p['parcel_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this request?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No parcels found. <a href="submit_parcel.php" class="alert-link">Submit one now</a>.
        </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <p>© <?php echo date('Y'); ?> UniParcel • All rights reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>