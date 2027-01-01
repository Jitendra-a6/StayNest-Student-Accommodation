
<?php
require_once "config/db.php";

// Get filter values
$city = trim($_GET["city"] ?? "");
$minBudget = trim($_GET["min_budget"] ?? "");
$maxBudget = trim($_GET["max_budget"] ?? "");
$gender = trim($_GET["gender"] ?? "");

$message = "";

// Validate budget
if ($minBudget !== "" && (!is_numeric($minBudget) || $minBudget < 0)) {
    $message = "Please enter a valid minimum budget.";
}

if ($maxBudget !== "" && (!is_numeric($maxBudget) || $maxBudget < 0)) {
    $message = "Please enter a valid maximum budget.";
}

if (
    $minBudget !== "" &&
    $maxBudget !== "" &&
    is_numeric($minBudget) &&
    is_numeric($maxBudget) &&
    (float)$minBudget > (float)$maxBudget
) {
    $message = "Minimum budget cannot be greater than maximum budget.";
}

// Get cities
$cityQuery = "SELECT DISTINCT city FROM properties ORDER BY city ASC";
$cityResult = $conn->query($cityQuery);

// Initial property search (for first page load)
if ($message === "") {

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

} else {
    $result = false;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find PG - StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            Stay<span>Nest.</span>
        </a>

        <a href="index.php" class="btn btn-outline-primary">
            Home
        </a>

    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-2">Find Your Perfect PG</h2>

    <p class="text-muted mb-4">
        Search student accommodation according to your requirements.
    </p>

    <!-- Search Form -->

    <div class="card shadow-sm border-0 p-4 mb-5">

        <h5 class="fw-bold mb-3">Search and Filter PGs</h5>

        <form id="searchForm" method="GET" action="properties.php">

            <div class="row g-3">

                <!-- City -->

                <div class="col-md-6 col-lg-3">

                    <label class="form-label">Select City</label>

                    <select name="city" class="form-select">

                        <option value="">All Cities</option>

                        <?php if ($cityResult): ?>

                            <?php while ($cityRow = $cityResult->fetch_assoc()): ?>

                                <option
                                    value="<?php echo htmlspecialchars($cityRow['city']); ?>"
                                    <?php echo ($city === $cityRow['city']) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($cityRow['city']); ?>
                                </option>

                            <?php endwhile; ?>

                        <?php endif; ?>

                    </select>

                </div>

                <!-- Minimum Budget -->

                <div class="col-md-6 col-lg-3">

                    <label class="form-label">Minimum Budget (₹)</label>

                    <input
                        type="number"
                        name="min_budget"
                        class="form-control"
                        placeholder="e.g. 5000"
                        min="0"
                        step="100"
                        value="<?php echo htmlspecialchars($minBudget); ?>"
                    >

                </div>

                <!-- Maximum Budget -->

                <div class="col-md-6 col-lg-3">

                    <label class="form-label">Maximum Budget (₹)</label>

                    <input
                        type="number"
                        name="max_budget"
                        class="form-control"
                        placeholder="e.g. 10000"
                        min="0"
                        step="100"
                        value="<?php echo htmlspecialchars($maxBudget); ?>"
                    >

                </div>

                <!-- Gender -->

                <div class="col-md-6 col-lg-3">

                    <label class="form-label">PG For</label>

                    <select name="gender" class="form-select">

                        <option value="">All Gender Types</option>

                        <option value="Male"
                            <?php echo ($gender === "Male") ? "selected" : ""; ?>>
                            Boys
                        </option>

                        <option value="Female"
                            <?php echo ($gender === "Female") ? "selected" : ""; ?>>
                            Girls
                        </option>

                        <option value="Any"
                            <?php echo ($gender === "Any") ? "selected" : ""; ?>>
                            Any Gender
                        </option>

                    </select>

                </div>

                <!-- Buttons -->

                <div class="col-12">

                    <button type="submit" class="btn btn-primary px-4">
                        Search PG
                    </button>

                    <button type="reset"
                            class="btn btn-outline-secondary px-4 ms-2"
                            id="resetButton">
                        Reset Filters
                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- Property Results -->

    <h4 class="fw-bold mb-4">Available PG Properties</h4>

    <div id="propertyResults" class="row g-4">

        <?php if ($message !== ""): ?>

            <div class="col-12">
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            </div>

        <?php elseif ($result && $result->num_rows > 0): ?>

            <?php while ($property = $result->fetch_assoc()): ?>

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

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info">
                    No PG properties found matching your filters.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

<!-- AJAX JavaScript -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchForm = document.getElementById("searchForm");
    const propertyResults = document.getElementById("propertyResults");
    const resetButton = document.getElementById("resetButton");

    // Function to search properties using AJAX

    function searchProperties() {

        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);

        propertyResults.innerHTML = `
            <div class="col-12 text-center py-4">
                <div class="spinner-border text-primary"></div>
                <p class="mt-2">Searching PG properties...</p>
            </div>
        `;

        fetch("search-properties.php?" + params.toString())

            .then(function (response) {

                if (!response.ok) {
                    throw new Error("Server error");
                }

                return response.text();

            })

            .then(function (data) {

                propertyResults.innerHTML = data;

                // Update browser URL without reloading
                const newUrl = params.toString()
                    ? "properties.php?" + params.toString()
                    : "properties.php";

                history.pushState({}, "", newUrl);

            })

            .catch(function (error) {

                console.error(error);

                propertyResults.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            Something went wrong. Please try again.
                        </div>
                    </div>
                `;

            });

    }

    // Search button
    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        searchProperties();

    });

    // Reset button
    resetButton.addEventListener("click", function () {

        searchForm.reset();

        searchProperties();

    });

    // Support browser back and forward buttons
    window.addEventListener("popstate", function () {

        const params = new URLSearchParams(window.location.search);

        searchForm.elements["city"].value = params.get("city") || "";
        searchForm.elements["min_budget"].value = params.get("min_budget") || "";
        searchForm.elements["max_budget"].value = params.get("max_budget") || "";
        searchForm.elements["gender"].value = params.get("gender") || "";

        searchProperties();

    });

});

</script>

<?php
if (isset($stmt)) {
    $stmt->close();
}

$conn->close();
?>

</body>
</html>
