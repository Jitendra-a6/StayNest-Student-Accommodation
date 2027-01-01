
<?php

function logAdminActivity($conn, $action, $description) {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $adminId = isset($_SESSION["user_id"])
        ? (int) $_SESSION["user_id"]
        : null;

    $stmt = $conn->prepare(
        "INSERT INTO admin_activity_logs
        (admin_id, action, description)
        VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "iss",
        $adminId,
        $action,
        $description
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

?>
