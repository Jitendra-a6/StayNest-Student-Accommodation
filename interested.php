
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$propertyId = (int)($_GET["id"] ?? 0);
$userId = (int)$_SESSION["user_id"];

if ($propertyId <= 0) {
    die("Invalid property ID.");
}

// Check whether property exists
$check = $conn->prepare(
    "SELECT id FROM properties WHERE id = ?"
);
$check->bind_param("i", $propertyId);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Property not found.");
}

$check->close();

// Save student interest
$stmt = $conn->prepare(
    "INSERT IGNORE INTO interested_users (user_id, property_id)
     VALUES (?, ?)"
);

$stmt->bind_param("ii", $userId, $propertyId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $message = "Your interest has been saved successfully!";
} else {
    $message = "You have already shown interest in this property.";
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayNest - Interest Saved</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5 text-center">

    <div class="card shadow border-0 p-5">

        <h2 class="text-success">Success!</h2>

        <p class="mt-3">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <a href="property-details.php?id=<?php echo $propertyId; ?>"
           class="btn btn-primary mt-3">
            Back to Property
        </a>

        <a href="properties.php" class="btn btn-outline-secondary mt-2">
            Browse More Properties
        </a>

    </div>

</div>

</body>
</html>
