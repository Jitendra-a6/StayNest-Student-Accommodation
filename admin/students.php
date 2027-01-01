
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

// Fetch all registered students
$sql = "SELECT id, name, email, phone, created_at
        FROM users
        WHERE role = 'student'
        ORDER BY id DESC";

$result = $conn->query($sql);

// Count total students
$countSql = "SELECT COUNT(*) AS total FROM users WHERE role = 'student'";
$countResult = $conn->query($countSql);
$totalStudents = $countResult->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | StayNest Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            background: #172554;
            min-height: 100vh;
            color: white;
            padding: 25px 15px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .content-card {
            border: none;
            border-radius: 12px;
        }

        .student-count {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">

            <h3 class="fw-bold mb-4">StayNest</h3>

            <a href="index.php">🏠 Dashboard</a>
            <a href="properties.php">🏢 Manage Properties</a>
            <a href="students.php">👨‍🎓 Manage Students</a>
            <a href="interests.php">❤️ Student Interests</a>
            <a href="../index.php">🌐 View Website</a>
            <a href="../logout.php">🚪 Logout</a>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="mb-4">
                <h2 class="fw-bold">Manage Students</h2>
                <p class="text-muted">
                    View all students registered on StayNest.
                </p>
            </div>

            <!-- TOTAL STUDENTS -->
            <div class="row mb-4">

                <div class="col-md-4">

                    <div class="student-count">
                        <h6 class="text-muted">Total Registered Students</h6>

                        <h2 class="fw-bold text-primary">
                            <?php echo (int)$totalStudents; ?>
                        </h2>
                    </div>

                </div>

            </div>

            <!-- STUDENTS TABLE -->
            <div class="card content-card shadow-sm p-3">

                <h5 class="fw-bold mb-3">Student List</h5>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Registration Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($result && $result->num_rows > 0) { ?>

                                <?php while ($student = $result->fetch_assoc()) { ?>

                                    <tr>

                                        <td>
                                            <?php echo (int)$student["id"]; ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student["name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student["email"]); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo !empty($student["phone"])
                                                ? htmlspecialchars($student["phone"])
                                                : "Not provided";
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo !empty($student["created_at"])
                                                ? date("d M Y", strtotime($student["created_at"]))
                                                : "N/A";
                                            ?>
                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No students registered yet.
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
