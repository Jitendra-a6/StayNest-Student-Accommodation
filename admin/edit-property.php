
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";
require_once "../includes/admin-activity.php";

$message = "";
$propertyId = (int)($_GET["id"] ?? 0);

if ($propertyId <= 0) {
    die("Invalid property ID.");
}

// Fetch existing property
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $propertyId);
$stmt->execute();

$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    die("Property not found.");
}

// Update property after form submission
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

    if (
        $name === "" || $city === "" || $location === "" ||
        $price === "" || $gender === "" || $rating === "" ||
        $roomType === "" || $description === "" || $image === ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (
        !is_numeric($price) || $price <= 0 ||
        !is_numeric($rating) || $rating < 0 || $rating > 5
    ) {
        $message = "Enter a valid price and rating.";

    } elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
        $message = "Please enter a valid image URL.";

    } else {

        $price = (float)$price;
        $rating = (float)$rating;

        $update = $conn->prepare(
            "UPDATE properties
             SET name = ?, city = ?, location = ?, price = ?,
                 gender = ?, rating = ?, room_type = ?,
                 description = ?, image = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "sssdsdsssi",
            $name,
            $city,
            $location,
            $price,
            $gender,
            $rating,
            $roomType,
            $description,
            $image,
            $propertyId
        );

        if ($update->execute()) {

            // Record property update in admin activity log
            $action = "Updated Property";

            $activityDescription =
                "Updated property: " . $name .
                " (Property ID: " . $propertyId . ")";

            logAdminActivity(
                $conn,
                $action,
                $activityDescription
            );

            $update->close();

            header("Location: properties.php?updated=1");
            exit;

        } else {
            $message = "Unable to update property.";
        }

        $update->close();
    }

    // Keep submitted values visible if validation fails
    $property = array_merge($property, [
        "name" => $name,
        "city" => $city,
        "location" => $location,
        "price" => $price,
        "gender" => $gender,
        "rating" => $rating,
        "room_type" => $roomType,
        "description" => $description,
        "image" => $image
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property | StayNest Admin</title>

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
            <h2 class="fw-bold">Edit Property</h2>
            <p class="text-muted">Update PG accommodation details.</p>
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
                    <input type="text" name="name" class="form-control"
                           value="<?php echo htmlspecialchars($property["name"]); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <select name="city" class="form-select" required>
                        <?php
                        $cities = ["Vadodara", "Ahmedabad", "Surat", "Rajkot"];
                        foreach ($cities as $cityOption) {
                            $selected = ($property["city"] === $cityOption) ? "selected" : "";
                            echo "<option value=\"" . htmlspecialchars($cityOption) . "\" $selected>"
                                . htmlspecialchars($cityOption) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control"
                           value="<?php echo htmlspecialchars($property["location"]); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Monthly Rent (₹)</label>
                    <input type="number" name="price" class="form-control"
                           min="1" step="0.01"
                           value="<?php echo htmlspecialchars((string)$property["price"]); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <?php foreach (["Male", "Female", "Any"] as $option) { ?>
                            <option value="<?php echo htmlspecialchars($option); ?>"
                                <?php echo ($property["gender"] === $option) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($option); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Rating</label>
                    <input type="number" name="rating" class="form-control"
                           min="0" max="5" step="0.1"
                           value="<?php echo htmlspecialchars((string)$property["rating"]); ?>" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Room Type</label>
                    <select name="room_type" class="form-select" required>
                        <?php
                        $roomTypes = ["Shared Room", "Private Room", "Double Sharing", "Triple Sharing"];
                        foreach ($roomTypes as $option) {
                            $selected = ($property["room_type"] === $option) ? "selected" : "";
                            echo "<option value=\"" . htmlspecialchars($option) . "\" $selected>"
                                . htmlspecialchars($option) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4" required><?php echo htmlspecialchars($property["description"]); ?></textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Property Image URL</label>
                    <input type="url" name="image" class="form-control"
                           value="<?php echo htmlspecialchars($property["image"]); ?>" required>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Update Property
                    </button>

                    <a href="properties.php" class="btn btn-secondary px-4">
                        Cancel
                    </a>
                </div>

            </div>

        </form>

    </div>

</div>

</body>
</html>
