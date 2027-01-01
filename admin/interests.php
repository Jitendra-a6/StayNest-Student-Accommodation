
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

// Fetch student interests
$sql = "
    SELECT
        iu.user_id,
        iu.property_id,
        iu.created_at,
        u.name AS student_name,
        u.email AS student_email,
        p.name AS property_name,
        p.city,
        p.price
    FROM interested_users iu
    INNER JOIN users u ON iu.user_id = u.id
    INNER JOIN properties p ON iu.property_id = p.id
    ORDER BY iu.created_at DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database Error: " . $conn->error);
}

// Total interests
$totalInterests = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Interests | StayNest Admin</title>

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

        .interest-count {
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

            <h2 class="fw-bold">Student Interests</h2>

            <p class="text-muted">
                View students interested in PG accommodations.
            </p>

            <!-- TOTAL INTERESTS -->
            <div class="row mb-4">

                <div class="col-md-4">

                    <div class="interest-count">

                        <h6 class="text-muted">Total Student Interests</h6>

                        <h2 class="fw-bold text-primary">
                            <?php echo (int)$totalInterests; ?>
                        </h2>

                    </div>

                </div>

            </div>

            <!-- INTEREST TABLE -->
            <div class="card content-card shadow-sm p-3">

                <h5 class="fw-bold mb-3">Interest Records</h5>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Property Name</th>
                                <th>City</th>
                                <th>Monthly Rent</th>
                                <th>Interest Date</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($result->num_rows > 0) { ?>

                                <?php while ($interest = $result->fetch_assoc()) { ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($interest["student_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($interest["student_email"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($interest["property_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($interest["city"]); ?>
                                        </td>

                                        <td>
                                            ₹<?php echo number_format((float)$interest["price"]); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo !empty($interest["created_at"])
                                                ? date("d M Y", strtotime($interest["created_at"]))
                                                : "N/A";
                                            ?>
                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No student interests found.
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

<?php
$conn->close();
?>

