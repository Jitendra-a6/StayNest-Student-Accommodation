
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

// Fetch all admin activity logs
$sql = "
    SELECT
        logs.id,
        logs.admin_id,
        logs.action,
        logs.description,
        logs.created_at,
        users.name AS admin_name,
        users.email AS admin_email
    FROM admin_activity_logs AS logs
    LEFT JOIN users ON logs.admin_id = users.id
    ORDER BY logs.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to fetch activity logs: " . $conn->error);
}

// Count total activities
$countResult = $conn->query(
    "SELECT COUNT(*) AS total FROM admin_activity_logs"
);

$totalActivities = $countResult->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Activity Logs | StayNest Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .main-card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            white-space: nowrap;
        }
    </style>
</head>

<body>

<div class="container-fluid py-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Admin Activity Logs</h2>
            <p class="text-muted">
                Track all activities performed by administrators.
            </p>
        </div>

        <a href="index.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    <div class="card main-card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="text-muted">Total Activities</h6>
            <h2 class="fw-bold text-primary">
                <?php echo (int)$totalActivities; ?>
            </h2>
        </div>
    </div>

    <div class="card main-card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($result->num_rows > 0) { ?>

                        <?php while ($log = $result->fetch_assoc()) { ?>

                            <tr>
                                <td>
                                    <?php echo (int)$log["id"]; ?>
                                </td>

                                <td>
                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $log["admin_name"] ?? "Unknown Admin"
                                        );
                                        ?>
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        <?php
                                        echo htmlspecialchars(
                                            $log["admin_email"] ?? ""
                                        );
                                        ?>
                                    </small>
                                </td>

                                <td>
                                    <?php
                                    $action = $log["action"];

                                    if ($action === "Added Property") {
                                        echo '<span class="badge bg-success">Added Property</span>';
                                    } elseif ($action === "Updated Property") {
                                        echo '<span class="badge bg-primary">Updated Property</span>';
                                    } elseif ($action === "Deleted Property") {
                                        echo '<span class="badge bg-danger">Deleted Property</span>';
                                    } else {
                                        echo '<span class="badge bg-secondary">'
                                            . htmlspecialchars($action) .
                                            '</span>';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $log["description"] ?? ""
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y, h:i A",
                                        strtotime($log["created_at"])
                                    );
                                    ?>
                                </td>
                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No activity records found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
