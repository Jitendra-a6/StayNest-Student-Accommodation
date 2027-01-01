
<?php
require_once "config/db.php";

$city = trim($_GET["city"] ?? "");
$minBudget = trim($_GET["min_budget"] ?? "");
$maxBudget = trim($_GET["max_budget"] ?? "");
$gender = trim($_GET["gender"] ?? "");

if (
    ($minBudget !== "" && (!is_numeric($minBudget) || $minBudget < 0)) ||
    ($maxBudget !== "" && (!is_numeric($maxBudget) || $maxBudget < 0)) ||
    ($minBudget !== "" && $maxBudget !== "" &&
     is_numeric($minBudget) && is_numeric($maxBudget) &&
     (float)$minBudget > (float)$maxBudget)
) {
    echo '<div class="alert alert-danger">Please enter a valid budget range.</div>';
    exit;
}

$minActive = ($minBudget !== "") ? 1 : 0;
$maxActive = ($maxBudget !== "") ? 1 : 0;

$minValue = ($minBudget !== "") ? (float)$minBudget : 0;
$maxValue = ($maxBudget !== "") ? (float)$maxBudget : 0;

$sql = "SELECT * FROM properties
        WHERE (? = '' OR city = ?)
        AND (? = 0 OR price >= ?)
        AND (? = 0 OR price <= ?)
        AND (? = '' OR gender = ? OR gender = 'Any')
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssididss",
    $city,
    $city,
    $minActive,
    $minValue,
    $maxActive,
    $maxValue,
    $gender,
    $gender
);

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    while ($property = $result->fetch_assoc()) {
?>

<div class="col-md-6 col-lg-4">

    <div class="property-card">

        <img
            src="<?php echo htmlspecialchars($property['image'] ?? ''); ?>"
            alt="PG property"
            class="property-image"
        >

        <div class="property-content">

            <span class="property-type">
                <?php echo htmlspecialchars($property['gender']); ?> PG
            </span>

            <h5>
                <?php echo htmlspecialchars($property['name']); ?>
            </h5>

            <p class="location">
                📍 <?php echo htmlspecialchars($property['city']); ?>
            </p>

            <p class="text-muted">
                <?php echo htmlspecialchars($property['location'] ?? ''); ?>
            </p>

            <div class="property-info">

                <span>
                    🛏️ <?php echo htmlspecialchars($property['room_type'] ?? ''); ?>
                </span>

                <span>
                    ⭐ <?php echo htmlspecialchars($property['rating']); ?>
                </span>

            </div>

            <div class="property-footer">

                <h5>
                    ₹<?php echo number_format((float)$property['price']); ?>
                    <small>/ month</small>
                </h5>

                <a
                    href="property-details.php?id=<?php echo (int)$property['id']; ?>"
                    class="btn btn-outline-primary"
                >
                    View Details
                </a>

            </div>

        </div>

    </div>

</div>

<?php
    }

} else {
    echo '<div class="col-12">
            <div class="alert alert-info">
                No PG properties found. Try different filters.
            </div>
          </div>';
}

$stmt->close();
$conn->close();
?>
