
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";
require_once "../includes/admin-activity.php";

$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $rating = trim($_POST["rating"] ?? "");
    $roomType = trim($_POST["room_type"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");

    // New owner details
    $ownerName = trim($_POST["owner_name"] ?? "");
    $ownerPhone = trim($_POST["owner_phone"] ?? "");

    if (
        $name === "" || $city === "" || $location === "" ||
        $price === "" || $gender === "" || $rating === "" ||
        $roomType === "" || $description === "" || $image === "" ||
        $ownerName === "" || $ownerPhone === ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (
        !is_numeric($price) || $price <= 0 ||
        !is_numeric($rating) || $rating < 0 || $rating > 5
    ) {
        $message = "Enter a valid price and rating.";

    } elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
        $message = "Enter a valid image URL.";

    } elseif (!preg_match('/^[0-9]{10,15}$/', $ownerPhone)) {
        $message = "Enter a valid owner phone number (10 to 15 digits).";

    } else {

        $price = (float) $price;
        $rating = (float) $rating;

        $stmt = $conn->prepare(
            "INSERT INTO properties
            (name, city, location, price, gender, rating, room_type,
             description, image, owner_name, owner_phone)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssdsdsssss",
            $name,
            $city,
            $location,
            $price,
            $gender,
            $rating,
            $roomType,
            $description,
            $image,
            $ownerName,
            $ownerPhone
        );

        if ($stmt->execute()) {

            $newPropertyId = $conn->insert_id;

            // Record admin activity
            $action = "Added Property";
            $activityDescription =
                "Added property: " . $name .
                " (Property ID: " . $newPropertyId . ")";

            logAdminActivity(
                $conn,
                $action,
                $activityDescription
            );

            $stmt->close();

            header("Location: properties.php?added=1");
            exit;

        } else {
            $message = "Unable to add property. Please try again.";
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Property | StayNest Admin</title>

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
            <h2 class="fw-bold">Add New Property</h2>
            <p class="text-muted">Enter the PG accommodation details.</p>
        </div>

        <a href="properties.php" class="btn btn-outline-secondary">
            Back to Properties
        </a>
    </div>

    <div class="card form-card shadow-sm p-4">

        <?php if ($message !== "") { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Property Name</label>
                    <input type="text" name="name"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <select name="city" class="form-select" required>
                        <option value="">Select City</option>
                        <option value="Vadodara">Vadodara</option>
                        <option value="Ahmedabad">Ahmedabad</option>
                        <option value="Surat">Surat</option>
                        <option value="Rajkot">Rajkot</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <input type="text" name="location"
                           class="form-control"
                           placeholder="Near Parul University" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Monthly Rent (₹)</label>
                    <input type="number" name="price"
                           class="form-control" min="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Any">Any</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Rating</label>
                    <input type="number" name="rating"
                           class="form-control"
                           min="0" max="5" step="0.1"
                           placeholder="4.5" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Room Type</label>
                    <select name="room_type" class="form-select" required>
                        <option value="">Select Room Type</option>
                        <option value="Shared Room">Shared Room</option>
                        <option value="Private Room">Private Room</option>
                        <option value="Double Sharing">Double Sharing</option>
                        <option value="Triple Sharing">Triple Sharing</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4" required></textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Property Image URL</label>
                    <input type="url" name="image"
                           class="form-control"
                           placeholder="https://example.com/image.jpg"
                           required>
                    <small class="text-muted">
                        Paste a direct image URL.
                    </small>
                </div>

                <!-- OWNER DETAILS -->
                <div class="col-12 mt-4">
                    <h5 class="fw-bold">Property Owner Details</h5>
                    <hr>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Owner Name</label>
                    <input type="text" name="owner_name"
                           class="form-control"
                           placeholder="Enter owner name" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Owner Phone Number</label>
                    <input type="tel" name="owner_phone"
                           class="form-control"
                           placeholder="Enter phone number"
                           pattern="[0-9]{10,15}"
                           minlength="10" maxlength="15" required>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Add Property
                    </button>

                    <a href="properties.php"
                       class="btn btn-secondary px-4">
                        Cancel
                    </a>
                </div>

            </div>

        </form>

    </div>

</div>

</body>
</html>
