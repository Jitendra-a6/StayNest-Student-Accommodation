
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$userId = (int) $_SESSION["user_id"];

// Get student information including profile photo
$stmt = $conn->prepare(
    "SELECT name, email, phone, profile_photo
     FROM users WHERE id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User account not found.");
}

// Count shortlisted properties
$countStmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM interested_users
     WHERE user_id = ?"
);
$countStmt->bind_param("i", $userId);
$countStmt->execute();

$totalShortlisted = $countStmt->get_result()->fetch_assoc()["total"];
$countStmt->close();

// Count unread notifications
$notificationStmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM notifications
     WHERE user_id = ? AND is_read = 0"
);
$notificationStmt->bind_param("i", $userId);
$notificationStmt->execute();

$unreadNotifications = $notificationStmt
    ->get_result()
    ->fetch_assoc()["total"];

$notificationStmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    <style>
        .dashboard-profile-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #dee2e6;
        }

        .dashboard-default-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
        }

        .notification-count {
            font-size: 12px;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            StayNest
        </a>

        <div class="d-flex flex-wrap gap-2">

            <a href="index.php" class="btn btn-outline-light btn-sm">
                Home
            </a>

            <a href="properties.php" class="btn btn-outline-light btn-sm">
                Find PG
            </a>

            <a href="shortlist.php" class="btn btn-outline-light btn-sm">
                Shortlist
            </a>

            <a href="notifications.php" class="btn btn-outline-light btn-sm">
                Notifications

                <?php if ((int)$unreadNotifications > 0) { ?>
                    <span class="badge bg-danger notification-count">
                        <?php echo (int)$unreadNotifications; ?>
                    </span>
                <?php } ?>
            </a>

            <a href="dashboard.php" class="btn btn-warning btn-sm">
                Dashboard
            </a>

            <a href="student-profile.php" class="btn btn-outline-light btn-sm">
                My Profile
            </a>

            <a href="logout.php" class="btn btn-outline-light btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">
        Welcome, <?php echo htmlspecialchars($user["name"]); ?>!
    </h2>

    <p class="text-muted">
        Welcome to your StayNest student dashboard.
    </p>

    <div class="row g-4 mt-3">

        <!-- My Profile -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100">

                <h4>My Profile</h4>

                <div class="text-center my-3">

                    <?php if (!empty($user["profile_photo"])) { ?>

                        <img
                            src="uploads/<?php echo rawurlencode(basename($user["profile_photo"])); ?>"
                            alt="Student Profile Photo"
                            class="dashboard-profile-photo"
                        >

                    <?php } else { ?>

                        <div class="dashboard-default-photo mx-auto">
                            👤
                        </div>

                    <?php } ?>

                </div>

                <hr>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($user["name"]); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($user["phone"] ?? "Not provided"); ?>
                </p>

                <a href="student-profile.php" class="btn btn-outline-primary mt-2">
                    Edit My Profile
                </a>

            </div>
        </div>

        <!-- My Shortlist -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100">

                <h4>My Shortlist ❤️</h4>

                <h1 class="text-primary mt-3">
                    <?php echo (int)$totalShortlisted; ?>
                </h1>

                <p class="text-muted">
                    Properties you have shortlisted.
                </p>

                <a href="shortlist.php" class="btn btn-primary">
                    View My Shortlist
                </a>

            </div>
        </div>

        <!-- My Notifications -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100">

                <h4>My Notifications 🔔</h4>

                <h1 class="text-primary mt-3">
                    <?php echo (int)$unreadNotifications; ?>
                </h1>

                <p class="text-muted">
                    Unread notifications waiting for you.
                </p>

                <a href="notifications.php" class="btn btn-primary">
                    View Notifications
                </a>

            </div>
        </div>

    </div>

    <!-- Explore Properties -->
    <div class="card shadow-sm border-0 p-4 mt-4">

        <h4>Find Your Perfect PG</h4>

        <p class="text-muted">
            Explore student accommodation options available on StayNest.
        </p>

        <a href="properties.php" class="btn btn-primary">
            Explore Properties
        </a>

    </div>

</div>

</body>
</html>
