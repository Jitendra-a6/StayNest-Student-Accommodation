
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

$userId = (int) $_SESSION["user_id"];
$message = "";
$messageType = "";

$stmt = $conn->prepare(
    "SELECT name, email, phone, password FROM users WHERE id = ? AND role = 'admin'"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$admin) {
    die("Admin account not found.");
}

// Update profile
if (isset($_POST["update_profile"])) {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "") {
        $message = "Name is required.";
        $messageType = "danger";
    } else {
        $update = $conn->prepare(
            "UPDATE users SET name = ?, phone = ? WHERE id = ? AND role = 'admin'"
        );
        $update->bind_param("ssi", $name, $phone, $userId);

        if ($update->execute()) {
            $message = "Profile updated successfully!";
            $messageType = "success";
            $_SESSION["user_name"] = $name;
            $admin["name"] = $name;
            $admin["phone"] = $phone;
        } else {
            $message = "Unable to update profile.";
            $messageType = "danger";
        }

        $update->close();
    }
}

// Change password
if (isset($_POST["change_password"])) {
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!password_verify($currentPassword, $admin["password"])) {
        $message = "Current password is incorrect.";
        $messageType = "danger";

    } elseif (strlen($newPassword) < 8) {
        $message = "New password must contain at least 8 characters.";
        $messageType = "danger";

    } elseif ($newPassword !== $confirmPassword) {
        $message = "New password and confirm password do not match.";
        $messageType = "danger";

    } elseif (password_verify($newPassword, $admin["password"])) {
        $message = "New password must be different from your current password.";
        $messageType = "danger";

    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $update = $conn->prepare(
            "UPDATE users SET password = ? WHERE id = ? AND role = 'admin'"
        );
        $update->bind_param("si", $hashedPassword, $userId);

        if ($update->execute()) {
            $message = "Password changed successfully!";
            $messageType = "success";
            $admin["password"] = $hashedPassword;
        } else {
            $message = "Unable to change password.";
            $messageType = "danger";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Profile - StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white p-3">
                    <h4 class="mb-0">Admin Account Settings</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($message !== "") { ?>
                        <div class="alert alert-<?php echo $messageType; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php } ?>

                    <h5 class="mb-3">Update Profile</h5>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($admin["name"]); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                class="form-control"
                                value="<?php echo htmlspecialchars($admin["email"]); ?>"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?php echo htmlspecialchars($admin["phone"] ?? ""); ?>">
                        </div>

                        <button
                            type="submit"
                            name="update_profile"
                            class="btn btn-primary">
                            Update Profile
                        </button>

                    </form>

                    <hr class="my-4">

                    <h5 class="mb-3">Change Password</h5>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input
                                type="password"
                                name="new_password"
                                class="form-control"
                                minlength="8"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                minlength="8"
                                required>
                        </div>

                        <button
                            type="submit"
                            name="change_password"
                            class="btn btn-success w-100">
                            Change Password
                        </button>

                    </form>

                    <hr>

                    <a href="index.php" class="btn btn-outline-secondary w-100">
                        Back to Admin Dashboard
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
