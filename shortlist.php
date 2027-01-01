
<?php
require_once "includes/auth.php";
requireLogin();

require_once "config/db.php";

$userId = (int) $_SESSION["user_id"];
$message = "";

// Remove property from shortlist
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "remove") {

    $propertyId = filter_input(INPUT_POST, "property_id", FILTER_VALIDATE_INT);

    if ($propertyId && $propertyId > 0) {

        $deleteStmt = $conn->prepare(
            "DELETE FROM interested_users
             WHERE user_id = ? AND property_id = ?"
        );

        $deleteStmt->bind_param("ii", $userId, $propertyId);

        if ($deleteStmt->execute() && $deleteStmt->affected_rows > 0) {
            header("Location: shortlist.php?removed=1");
            exit;
        }

        $deleteStmt->close();
        header("Location: shortlist.php?removed=0");
        exit;
    }

    header("Location: shortlist.php?removed=0");
    exit;
}

// Success or error message
if (isset($_GET["removed"])) {
    if ($_GET["removed"] === "1") {
        $message = "Property removed from your shortlist successfully.";
    } else {
        $message = "Unable to remove this property. Please try again.";
    }
}

// Fetch shortlisted properties
$sql = "
    SELECT p.*
    FROM interested_users iu
    INNER JOIN properties p
        ON iu.property_id = p.id
    WHERE iu.user_id = ?
    ORDER BY iu.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$totalShortlisted = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Shortlist | StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    <style>
        .shortlist-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .shortlist-card {
            height: 100%;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .shortlist-card .card-body {
            padding: 20px;
        }

        .property-price {
            color: #0d6efd;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            StayNest
        </a>

        <div class="d-flex flex-wrap gap-2">

            <a href="index.php" class="btn btn-outline-light btn-sm">
                Home
            </a>

            <a href="properties.php" class="btn btn-outline-light btn-sm">
                Find PG
            </a>

            <a href="dashboard.php" class="btn btn-outline-light btn-sm">
                Dashboard
            </a>

            <a href="shortlist.php" class="btn btn-warning btn-sm">
                Shortlist
            </a>

        </div>

    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

        <div>
            <h2 class="fw-bold mb-2">My Shortlisted PGs ❤️</h2>

            <p class="text-muted mb-0">
                Properties you have shown interest in.
            </p>
        </div>

        <span class="badge bg-primary fs-6 mt-2">
            <?php echo (int)$totalShortlisted; ?> Saved Properties
        </span>

    </div>

    <?php if ($message !== "") { ?>
        <div class="alert alert-<?php echo isset($_GET["removed"]) && $_GET["removed"] === "1" ? "success" : "danger"; ?> mt-3">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="row g-4 mt-2">

        <?php if ($totalShortlisted > 0) { ?>

            <?php while ($property = $result->fetch_assoc()) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card shortlist-card">

                        <?php if (!empty($property["image"])) { ?>

                            <img
                                src="<?php echo htmlspecialchars($property["image"]); ?>"
                                alt="<?php echo htmlspecialchars($property["name"]); ?>"
                                class="shortlist-image"
                            >

                        <?php } else { ?>

                            <div class="shortlist-image bg-secondary text-white d-flex align-items-center justify-content-center">
                                No Image Available
                            </div>

                        <?php } ?>

                        <div class="card-body">

                            <span class="badge bg-info text-dark mb-2">
                                <?php echo htmlspecialchars($property["gender"]); ?> PG
                            </span>

                            <h5 class="fw-bold">
                                <?php echo htmlspecialchars($property["name"]); ?>
                            </h5>

                            <p class="text-muted mb-2">
                                📍 <?php echo htmlspecialchars($property["city"]); ?>
                            </p>

                            <p class="text-muted">
                                <?php echo htmlspecialchars($property["location"] ?? ""); ?>
                            </p>

                            <div class="d-flex justify-content-between mb-3">

                                <span>
                                    🛏️ <?php echo htmlspecialchars($property["room_type"] ?? "Not specified"); ?>
                                </span>

                                <span>
                                    ⭐ <?php echo htmlspecialchars($property["rating"] ?? "N/A"); ?>
                                </span>

                            </div>

                            <h5 class="property-price mb-3">
                                ₹<?php echo number_format((float)$property["price"]); ?>
                                <small class="text-muted fw-normal">/ month</small>
                            </h5>

                            <a
                                href="property-details.php?id=<?php echo (int)$property["id"]; ?>"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                View Details
                            </a>

                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to remove this property from your shortlist?');">

                                <input type="hidden" name="action" value="remove">

                                <input
                                    type="hidden"
                                    name="property_id"
                                    value="<?php echo (int)$property["id"]; ?>"
                                >

                                <button type="submit" class="btn btn-outline-danger w-100">
                                    Remove from Shortlist
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="card border-0 shadow-sm p-5 text-center">

                    <div class="display-3 mb-3">❤️</div>

                    <h4 class="fw-bold">
                        Your Shortlist is Empty
                    </h4>

                    <p class="text-muted">
                        You haven't saved any PG properties yet.
                        Explore properties and add your favourites here.
                    </p>

                    <a href="properties.php" class="btn btn-primary mt-2">
                        Explore PG Properties
                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

    <div class="mt-4">
        <a href="properties.php" class="btn btn-outline-secondary">
            ← Back to Properties
        </a>
    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
