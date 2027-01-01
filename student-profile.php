
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$userId = (int) $_SESSION["user_id"];
$message = "";
$messageType = "danger";

// Fetch student details
$stmt = $conn->prepare(
    "SELECT name, email, phone, password, profile_photo
     FROM users WHERE id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User account not found.");
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $formType = $_POST["form_type"] ?? "";

    // 1. Update profile
    if ($formType === "profile") {

        $name = trim($_POST["name"] ?? "");
        $phone = trim($_POST["phone"] ?? "");

        if ($name === "") {
            $message = "Name cannot be empty.";

        } elseif (
            $phone !== "" &&
            !preg_match("/^[0-9]{10}$/", $phone)
        ) {
            $message = "Please enter a valid 10-digit phone number.";

        } else {

            $update = $conn->prepare(
                "UPDATE users SET name = ?, phone = ? WHERE id = ?"
            );

            $update->bind_param("ssi", $name, $phone, $userId);

            if ($update->execute()) {

                $_SESSION["user_name"] = $name;

                $message = "Profile updated successfully!";
                $messageType = "success";

                $user["name"] = $name;
                $user["phone"] = $phone;

            } else {
                $message = "Unable to update profile.";
            }

            $update->close();
        }
    }

    // 2. Change password
    elseif ($formType === "password") {

        $currentPassword = $_POST["current_password"] ?? "";
        $newPassword = $_POST["new_password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";

        if (
            $currentPassword === "" ||
            $newPassword === "" ||
            $confirmPassword === ""
        ) {
            $message = "Please fill in all password fields.";

        } elseif (!password_verify($currentPassword, $user["password"])) {
            $message = "Your current password is incorrect.";

        } elseif (strlen($newPassword) < 8) {
            $message = "New password must contain at least 8 characters.";

        } elseif ($newPassword !== $confirmPassword) {
            $message = "New passwords do not match.";

        } elseif ($currentPassword === $newPassword) {
            $message = "New password must be different from current password.";

        } else {

            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            $updatePassword = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $updatePassword->bind_param(
                "si",
                $hashedPassword,
                $userId
            );

            if ($updatePassword->execute()) {
                $message = "Password changed successfully!";
                $messageType = "success";
                $user["password"] = $hashedPassword;
            } else {
                $message = "Unable to change password.";
            }

            $updatePassword->close();
        }
    }

    // 3. Upload profile photo
    elseif ($formType === "photo") {

        if (
            !isset($_FILES["profile_photo"]) ||
            $_FILES["profile_photo"]["error"] === UPLOAD_ERR_NO_FILE
        ) {
            $message = "Please select a photo.";

        } elseif ($_FILES["profile_photo"]["error"] !== UPLOAD_ERR_OK) {
            $message = "Photo upload failed. Please try again.";

        } elseif ($_FILES["profile_photo"]["size"] > 2 * 1024 * 1024) {
            $message = "Photo size must be less than 2 MB.";

        } else {

            $tmpName = $_FILES["profile_photo"]["tmp_name"];
            $imageInfo = getimagesize($tmpName);

            if ($imageInfo === false) {
                $message = "Please upload a valid image.";

            } else {

                $allowedTypes = [
                    IMAGETYPE_JPEG => "jpg",
                    IMAGETYPE_PNG => "png",
                    IMAGETYPE_WEBP => "webp"
                ];

                $imageType = $imageInfo[2];

                if (!isset($allowedTypes[$imageType])) {
                    $message = "Only JPG, PNG and WEBP images are allowed.";

                } else {

                    $extension = $allowedTypes[$imageType];

                    $newFileName = bin2hex(random_bytes(16))
                        . "." . $extension;

                    $uploadDirectory = __DIR__ . "/uploads/";

                    if (!is_dir($uploadDirectory)) {
                        mkdir($uploadDirectory, 0755, true);
                    }

                    $destination = $uploadDirectory . $newFileName;

                    if (move_uploaded_file($tmpName, $destination)) {

                        $photoUpdate = $conn->prepare(
                            "UPDATE users SET profile_photo = ? WHERE id = ?"
                        );

                        $photoUpdate->bind_param(
                            "si",
                            $newFileName,
                            $userId
                        );

                        if ($photoUpdate->execute()) {

                            // Delete previous photo after successful update
                            if (!empty($user["profile_photo"])) {
                                $oldPhoto = basename($user["profile_photo"]);
                                $oldPath = $uploadDirectory . $oldPhoto;

                                if (is_file($oldPath)) {
                                    unlink($oldPath);
                                }
                            }

                            $user["profile_photo"] = $newFileName;

                            $message = "Profile photo uploaded successfully!";
                            $messageType = "success";

                        } else {

                            if (is_file($destination)) {
                                unlink($destination);
                            }

                            $message = "Unable to save profile photo.";
                        }

                        $photoUpdate->close();

                    } else {
                        $message = "Unable to upload photo. Check the uploads folder.";
                    }
                }
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .profile-photo {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #dee2e6;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            StayNest
        </a>

        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            Back to Dashboard
        </a>

    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <?php if ($message !== "") { ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <!-- Profile Photo -->
            <div class="card shadow-sm border-0 p-4 mb-4 text-center">

                <h3 class="fw-bold mb-3">Profile Photo</h3>

                <?php if (!empty($user["profile_photo"])) { ?>

                    <img
                        src="uploads/<?php echo rawurlencode(basename($user["profile_photo"])); ?>"
                        alt="Student Profile Photo"
                        class="profile-photo mb-3"
                    >

                <?php } else { ?>

                    <div class="mb-3">
                        <span class="fs-1">👤</span>
                    </div>

                    <p class="text-muted">No profile photo uploaded yet.</p>

                <?php } ?>

                <form method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="form_type" value="photo">

                    <div class="mb-3 text-start">
                        <label class="form-label">Choose Profile Photo</label>

                        <input
                            type="file"
                            name="profile_photo"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        <small class="text-muted">
                            JPG, PNG or WEBP. Maximum size: 2 MB.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Upload Photo
                    </button>

                </form>

            </div>

            <!-- Profile Information -->
            <div class="card shadow-sm border-0 p-4 mb-4">

                <h3 class="fw-bold mb-2">My Profile</h3>

                <p class="text-muted">
                    Update your personal information.
                </p>

                <form method="POST">

                    <input type="hidden" name="form_type" value="profile">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo htmlspecialchars($user["name"]); ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>

                        <input
                            type="email"
                            class="form-control"
                            value="<?php echo htmlspecialchars($user["email"]); ?>"
                            readonly
                        >

                        <small class="text-muted">
                            Email address cannot be changed here.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Phone Number</label>

                        <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                            placeholder="Enter 10-digit phone number"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Save Changes
                    </button>

                </form>

            </div>

            <!-- Change Password -->
            <div class="card shadow-sm border-0 p-4">

                <h3 class="fw-bold mb-2">Change Password</h3>

                <p class="text-muted">
                    Update your account password securely.
                </p>

                <form method="POST">

                    <input type="hidden" name="form_type" value="password">

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control"
                            placeholder="Enter current password"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>

                        <input
                            type="password"
                            name="new_password"
                            class="form-control"
                            minlength="8"
                            placeholder="Enter new password"
                            required
                        >

                        <small class="text-muted">
                            Minimum 8 characters.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            minlength="8"
                            placeholder="Confirm new password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Change Password
                    </button>

                </form>

            </div>

            <a href="dashboard.php"
               class="btn btn-outline-secondary w-100 mt-3">
                Back to Dashboard
            </a>

        </div>

    </div>

</div>

</body>
</html>
    