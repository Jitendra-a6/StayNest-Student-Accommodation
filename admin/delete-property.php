
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";
require_once "../includes/admin-activity.php";

// Allow deletion only through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: properties.php");
    exit;
}

$propertyId = (int)($_POST["id"] ?? 0);

if ($propertyId <= 0) {
    header("Location: properties.php?error=invalid");
    exit;
}

// Fetch property name before deleting
$fetch = $conn->prepare(
    "SELECT name FROM properties WHERE id = ?"
);

$fetch->bind_param("i", $propertyId);
$fetch->execute();

$result = $fetch->get_result();
$property = $result->fetch_assoc();

$fetch->close();

if (!$property) {
    header("Location: properties.php?error=delete");
    exit;
}

// Delete the selected property
$stmt = $conn->prepare(
    "DELETE FROM properties WHERE id = ?"
);

$stmt->bind_param("i", $propertyId);

if ($stmt->execute() && $stmt->affected_rows > 0) {

    // Record deletion in admin activity log
    $action = "Deleted Property";

    $activityDescription =
        "Deleted property: " . $property["name"] .
        " (Property ID: " . $propertyId . ")";

    logAdminActivity(
        $conn,
        $action,
        $activityDescription
    );

    $stmt->close();
    $conn->close();

    header("Location: properties.php?deleted=1");
    exit;

} else {
    $stmt->close();
    $conn->close();

    header("Location: properties.php?error=delete");
    exit;
}
?>
