
<?php
require_once "config/db.php";

// Get property ID from URL
$propertyId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if (!$propertyId || $propertyId <= 0) {
    die("Invalid property ID.");
}

// Fetch property details
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $propertyId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Property not found.");
}

$property = $result->fetch_assoc();
$stmt->close();

// Fetch property amenities
$amenityStmt = $conn->prepare("
    SELECT a.name
    FROM amenities a
    INNER JOIN property_amenities pa
        ON a.id = pa.amenity_id
    WHERE pa.property_id = ?
");

$amenityStmt->bind_param("i", $propertyId);
$amenityStmt->execute();

$amenityResult = $amenityStmt->get_result();

// Prepare owner contact details
$ownerName = $property["owner_name"] ?? "";
$ownerPhone = $property["owner_phone"] ?? "";

// Remove spaces and symbols for WhatsApp and phone links
$cleanPhone = preg_replace('/[^0-9]/', '', $ownerPhone);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($property["name"]); ?> | StayNest
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    <style>
        .owner-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e5e7eb;
        }

        .owner-card h4 {
            font-weight: 700;
        }

        .contact-buttons a {
            min-width: 140px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- BACK BUTTON -->
    <a href="properties.php" class="btn btn-outline-secondary mb-4">
        ← Back to Properties
    </a>

    <!-- PROPERTY DETAILS -->
    <div class="row g-4">

        <div class="col-lg-7">

            <img
                src="<?php echo htmlspecialchars($property["image"] ?? ""); ?>"
                alt="PG Property"
                class="img-fluid rounded shadow"
                style="width:100%; max-height:450px; object-fit:cover;"
            >

        </div>

        <div class="col-lg-5">

            <span class="badge bg-primary mb-2">
                <?php echo htmlspecialchars($property["gender"]); ?> PG
            </span>

            <h2>
                <?php echo htmlspecialchars($property["name"]); ?>
            </h2>

            <p class="text-muted">
                📍 <?php echo htmlspecialchars($property["city"]); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($property["location"] ?? ""); ?>
            </p>

            <h3 class="text-primary">
                ₹<?php echo number_format((float)$property["price"]); ?>
                <small class="fs-6 text-muted">/ month</small>
            </h3>

            <hr>

            <p>
                <strong>Room Type:</strong>
                <?php echo htmlspecialchars($property["room_type"] ?? "Not specified"); ?>
            </p>

            <p>
                <strong>Rating:</strong>
                ⭐ <?php echo htmlspecialchars($property["rating"]); ?>/5
            </p>

        </div>

    </div>

    <hr class="my-5">

    <!-- ABOUT PROPERTY -->
    <h3>About This Property</h3>

    <p>
        <?php
        echo nl2br(htmlspecialchars(
            $property["description"] ?? "No description available."
        ));
        ?>
    </p>

    <hr class="my-4">

    <!-- AMENITIES -->
    <h3>Available Amenities</h3>

    <div class="row mt-3">

        <?php if ($amenityResult->num_rows > 0) { ?>

            <?php while ($amenity = $amenityResult->fetch_assoc()) { ?>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 text-center">
                        <?php echo htmlspecialchars($amenity["name"]); ?>
                    </div>
                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No amenities added yet.</p>

        <?php } ?>

    </div>

    <hr class="my-4">

    <!-- CONTACT PROPERTY OWNER -->
    <div class="owner-card mb-4">

        <h3 class="mb-3">Contact Property Owner</h3>

        <?php if ($ownerName !== "" && $cleanPhone !== "") { ?>

            <h4>
                <?php echo htmlspecialchars($ownerName); ?>
            </h4>

            <p class="text-muted">
                📞 <?php echo htmlspecialchars($ownerPhone); ?>
            </p>

            <div class="contact-buttons d-flex flex-wrap gap-2 mt-3">

                <a
                    href="https://wa.me/<?php echo htmlspecialchars($cleanPhone); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-success"
                >
                    WhatsApp
                </a>

                <a
                    href="tel:<?php echo htmlspecialchars($cleanPhone); ?>"
                    class="btn btn-primary"
                >
                    Call Now
                </a>

            </div>

        <?php } else { ?>

            <p class="text-muted mb-0">
                Owner contact details are not available yet.
                Please check back later.
            </p>

        <?php } ?>

    </div>

    <hr class="my-4">

    <!-- I'M INTERESTED BUTTON -->
    <div class="text-center mb-4">

        <a href="interested.php?id=<?php echo (int)$propertyId; ?>"
           class="btn btn-primary btn-lg">

            ❤️ I'm Interested

        </a>

    </div>

</div>

</body>
</html>

<?php
$amenityStmt->close();
$conn->close();
?>
