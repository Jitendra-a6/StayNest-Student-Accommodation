
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$userId = (int) $_SESSION["user_id"];
$propertyId = (int) ($_GET["id"] ?? 0);

if ($propertyId > 0) {

    $stmt = $conn->prepare(
        "DELETE FROM interested_users
         WHERE user_id = ? AND property_id = ?"
    );

    $stmt->bind_param("ii", $userId, $propertyId);
    $stmt->execute();

    $stmt->close();
}

$conn->close();

header("Location: shortlist.php");
exit;
?>
