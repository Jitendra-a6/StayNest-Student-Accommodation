
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";
require_once "../includes/admin-activity.php";

$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $notificationMessage = trim($_POST["message"] ?? "");
    $recipient = $_POST["recipient"] ?? "all";

    if ($title === "" || $notificationMessage === "") {
        $message = "Please enter both title and message.";

    } elseif (!in_array($recipient, ["all", "individual"], true)) {
        $message = "Invalid recipient selection.";

    } else {

        if ($recipient === "all") {

            $stmt = $conn->prepare(
                "INSERT INTO notifications (user_id, title, message)
                 SELECT id, ?, ?
                 FROM users
                 WHERE role = 'student'"
            );

            $stmt->bind_param("ss", $title, $notificationMessage);

        } else {

            $studentId = filter_var(
                $_POST["student_id"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$studentId || $studentId <= 0) {
                $message = "Please select a valid student.";
            } else {

                $check = $conn->prepare(
                    "SELECT id FROM users
                     WHERE id = ? AND role = 'student'"
                );

                $check->bind_param("i", $studentId);
                $check->execute();

                $studentExists = $check->get_result()->num_rows > 0;
                $check->close();

                if (!$studentExists) {
                    $message = "Selected student was not found.";
                } else {
                    $stmt = $conn->prepare(
                        "INSERT INTO notifications
                         (user_id, title, message)
                         VALUES (?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "iss",
                        $studentId,
                        $title,
                        $notificationMessage
                    );
                }
            }
        }

        if ($message === "" && isset($stmt)) {

            if ($stmt->execute()) {

                $sentCount = $stmt->affected_rows;
                $stmt->close();

                $action = "Sent Notification";
                $description =
                    "Sent notification: " . $title .
                    " (Recipients: " . $sentCount . ")";

                logAdminActivity($conn, $action, $description);

                $message = "Notification sent successfully to " .
                           $sentCount . " student(s).";

                $messageType = "success";

            } else {
                $message = "Unable to send notification.";
                $stmt->close();
            }
        }
    }
}

// Fetch students for individual notification
$students = $conn->query(
    "SELECT id, name, email
     FROM users
     WHERE role = 'student'
     ORDER BY name ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Send Notification | StayNest Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .form-card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Send Notification</h2>
            <p class="text-muted">
                Send announcements to StayNest students.
            </p>
        </div>

        <a href="index.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    <div class="card form-card shadow-sm p-4">

        <?php if ($message !== "") { ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Notification Title</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Example: New PG Properties Available"
                       maxlength="255"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Notification Message</label>

                <textarea name="message"
                          class="form-control"
                          rows="4"
                          placeholder="Enter your announcement..."
                          required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Send Notification To</label>

                <select name="recipient"
                        id="recipient"
                        class="form-select"
                        onchange="toggleStudent()">

                    <option value="all">All Students</option>
                    <option value="individual">One Student</option>

                </select>
            </div>

            <div class="mb-3" id="studentSection" style="display:none;">

                <label class="form-label">Select Student</label>

                <select name="student_id" class="form-select">

                    <option value="">Select Student</option>

                    <?php while ($student = $students->fetch_assoc()) { ?>

                        <option value="<?php echo (int)$student["id"]; ?>">
                            <?php
                            echo htmlspecialchars(
                                $student["name"] . " (" . $student["email"] . ")"
                            );
                            ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <button type="submit" class="btn btn-primary px-4">
                Send Notification
            </button>

            <a href="index.php" class="btn btn-secondary px-4">
                Cancel
            </a>

        </form>

    </div>

</div>

<script>
function toggleStudent() {

    const recipient = document.getElementById("recipient").value;

    const studentSection = document.getElementById("studentSection");

    studentSection.style.display =
        recipient === "individual" ? "block" : "none";
}
</script>

</body>
</html>

<?php
$students->free();
$conn->close();
?>
