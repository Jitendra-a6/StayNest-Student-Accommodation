
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

// Count total students
$studentQuery = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'student'"
);
$totalStudents = $studentQuery->fetch_assoc()["total"];

// Count total properties
$propertyQuery = $conn->query(
    "SELECT COUNT(*) AS total FROM properties"
);
$totalProperties = $propertyQuery->fetch_assoc()["total"];

// Count total interests
$interestQuery = $conn->query(
    "SELECT COUNT(*) AS total FROM interested_users"
);
$totalInterests = $interestQuery->fetch_assoc()["total"];

// Count total admins
$adminQuery = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'admin'"
);
$totalAdmins = $adminQuery->fetch_assoc()["total"];

// Count total admin activities
$activityQuery = $conn->query(
    "SELECT COUNT(*) AS total FROM admin_activity_logs"
);
$totalActivities = $activityQuery->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #172554;
            padding: 25px 15px;
        }

        .sidebar h3 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #dbeafe;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            color: white;
            min-height: 145px;
        }

        .stat-card h2 {
            font-size: 32px;
            font-weight: bold;
        }

        .stat-card p {
            margin-bottom: 0;
        }

        .welcome-card,
        .action-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .action-card {
            height: 100%;
        }

        .action-card a {
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">

            <h3>StayNest</h3>

            <a href="index.php" class="active">Dashboard</a>
            <a href="properties.php">Manage Properties</a>
            <a href="add-property.php">Add Property</a>
            <a href="students.php">Manage Students</a>
            <a href="interests.php">Student Interests</a>
            <a href="activity-logs.php">Activity Logs</a>

            <hr class="text-light">

            <a href="profile.php">My Profile</a>
            <a href="../index.php" target="_blank">View Website</a>
            <a href="logout.php">Logout</a>

        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold mb-4">Admin Dashboard</h2>

            <!-- Welcome Card -->
            <div class="welcome-card mb-4">

                <h4>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION["user_name"] ?? "Admin"); ?>!
                </h4>

                <p class="text-muted mb-3">
                    Manage your StayNest student accommodation platform from here.
                </p>

                <a href="profile.php" class="btn btn-primary">
                    Manage My Profile
                </a>

            </div>

            <!-- Statistics -->
            <div class="row g-4 mb-4">

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card bg-primary">
                        <h2><?php echo $totalStudents; ?></h2>
                        <p>Total Students</p>
                        <a href="students.php" class="text-white">
                            View Students →
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card bg-success">
                        <h2><?php echo $totalProperties; ?></h2>
                        <p>Total Properties</p>
                        <a href="properties.php" class="text-white">
                            View Properties →
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card bg-warning text-dark">
                        <h2><?php echo $totalInterests; ?></h2>
                        <p>Total Interests</p>
                        <a href="interests.php" class="text-dark">
                            View Interests →
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card bg-dark">
                        <h2><?php echo $totalAdmins; ?></h2>
                        <p>Total Admins</p>
                        <span>Registered Admin Accounts</span>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stat-card bg-info text-dark">
                        <h2><?php echo $totalActivities; ?></h2>
                        <p>Total Activities</p>
                        <a href="activity-logs.php" class="text-dark">
                            View Activity Logs →
                        </a>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <h4 class="fw-bold mb-3">Quick Actions</h4>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="action-card">
                        <h5>Add New Property</h5>
                        <p class="text-muted">
                            Register a new PG or student accommodation.
                        </p>
                        <a href="add-property.php">Add Property →</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="action-card">
                        <h5>Manage Students</h5>
                        <p class="text-muted">
                            View registered student accounts.
                        </p>
                        <a href="students.php">View Students →</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="action-card">
                        <h5>Student Interests</h5>
                        <p class="text-muted">
                            Check which properties students like.
                        </p>
                        <a href="interests.php">View Interests →</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="action-card">
                        <h5>Admin Activity Logs</h5>
                        <p class="text-muted">
                            Monitor property additions, updates and deletions.
                        </p>
                        <a href="activity-logs.php">View Activity Logs →</a>
                    </div>
                </div>

            </div>

            <footer class="text-center text-muted mt-5">
                StayNest Admin Panel © <?php echo date("Y"); ?>
            </footer>

        </div>

    </div>
</div>

</body>
</html>
