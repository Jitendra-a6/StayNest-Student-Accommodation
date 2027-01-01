
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$userId = (int) $_SESSION["user_id"];

$message = "";
$messageType = "success";

// Handle notification actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $notificationId = filter_input(
        INPUT_POST,
        "notification_id",
        FILTER_VALIDATE_INT
    );

    $action = $_POST["action"] ?? "";

    if ($notificationId && $notificationId > 0) {

        if ($action === "read") {

            $update = $conn->prepare(
                "UPDATE notifications
                 SET is_read = 1
                 WHERE id = ? AND user_id = ?"
            );

            $update->bind_param("ii", $notificationId, $userId);

            if ($update->execute()) {
                $message = "Notification marked as read.";
            } else {
                $message = "Unable to update notification.";
                $messageType = "danger";
            }

            $update->close();

        } elseif ($action === "delete") {

            $delete = $conn->prepare(
                "DELETE FROM notifications
                 WHERE id = ? AND user_id = ?"
            );

            $delete->bind_param("ii", $notificationId, $userId);

            if ($delete->execute() && $delete->affected_rows > 0) {
                $message = "Notification deleted successfully.";
            } else {
                $message = "Unable to delete notification.";
                $messageType = "danger";
            }

            $delete->close();

        } else {
            $message = "Invalid action.";
            $messageType = "danger";
        }

    } else {
        $message = "Invalid notification ID.";
        $messageType = "danger";
    }
}

// Count unread notifications
$countQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM notifications
     WHERE user_id = ? AND is_read = 0"
);

$countQuery->bind_param("i", $userId);
$countQuery->execute();

$unreadCount = (int)$countQuery
    ->get_result()
    ->fetch_assoc()["total"];

$countQuery->close();

// Fetch notifications
$stmt = $conn->prepare(
    "SELECT id, title, message, is_read, created_at
     FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$notifications = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Notifications | StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .notification-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .unread {
            border-left: 5px solid #0d6efd;
            background: #eef5ff;
        }

        .read {
            border-left: 5px solid #adb5bd;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">My Notifications</h2>
            <p class="text-muted">
                Stay updated with StayNest announcements.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="mb-3">
        <strong>Unread notifications:</strong>

        <span class="badge bg-primary">
            <?php echo $unreadCount; ?>
        </span>
    </div>

    <?php if ($notifications->num_rows > 0) { ?>

        <?php while ($notification = $notifications->fetch_assoc()) { ?>

            <div class="card notification-card shadow-sm
                <?php echo ((int)$notification["is_read"] === 0)
                    ? "unread" : "read"; ?>">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <h5 class="fw-bold">
                            <?php echo htmlspecialchars($notification["title"]); ?>
                        </h5>

                        <?php if ((int)$notification["is_read"] === 0) { ?>
                            <span class="badge bg-primary">Unread</span>
                        <?php } else { ?>
                            <span class="badge bg-secondary">Read</span>
                        <?php } ?>

                    </div>

                    <p class="mt-2 mb-2">
                        <?php
                        echo nl2br(
                            htmlspecialchars($notification["message"])
                        );
                        ?>
                    </p>

                    <small class="text-muted d-block mb-3">
                        <?php
                        echo date(
                            "d M Y, h:i A",
                            strtotime($notification["created_at"])
                        );
                        ?>
                    </small>

                    <div class="d-flex gap-2">

                        <?php if ((int)$notification["is_read"] === 0) { ?>

                            <form method="POST">
                                <input type="hidden"
                                       name="notification_id"
                                       value="<?php echo (int)$notification["id"]; ?>">

                                <input type="hidden" name="action" value="read">

                                <button type="submit"
                                        class="btn btn-sm btn-primary">
                                    Mark as Read
                                </button>
                            </form>

                        <?php } ?>

                        <form method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this notification?');">

                            <input type="hidden"
                                   name="notification_id"
                                   value="<?php echo (int)$notification["id"]; ?>">

                            <input type="hidden" name="action" value="delete">

                            <button type="submit"
                                    class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>
            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="card shadow-sm border-0 p-5 text-center">
            <h5>No Notifications Yet</h5>

            <p class="text-muted mb-0">
                You will see admin announcements here.
            </p>
        </div>

    <?php } ?>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>