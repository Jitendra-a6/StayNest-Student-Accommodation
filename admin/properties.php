
<?php
require_once "../includes/admin-auth.php";
require_once "../config/db.php";

// Fetch all properties
$sql = "SELECT * FROM properties ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties | StayNest Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            background: #172554;
            min-height: 100vh;
            color: white;
            padding: 25px 15px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .content-card {
            border: none;
            border-radius: 12px;
        }

        .property-img {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">

            <h3 class="fw-bold mb-4">StayNest</h3>

            <a href="index.php">🏠 Dashboard</a>
            <a href="properties.php">🏢 Manage Properties</a>
            <a href="students.php">👨‍🎓 Manage Students</a>
            <a href="interests.php">❤️ Student Interests</a>
            <a href="../index.php">🌐 View Website</a>
            <a href="../logout.php">🚪 Logout</a>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h2 class="fw-bold">Manage Properties</h2>
                    <p class="text-muted">
                        View and manage all PG accommodations.
                    </p>
                </div>

                <a href="add-property.php" class="btn btn-primary">
                    + Add New Property
                </a>

            </div>

            <!-- SUCCESS / ERROR MESSAGES -->
            <?php if (isset($_GET["deleted"])) { ?>

                <div class="alert alert-success alert-dismissible fade show">
                    Property deleted successfully.
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>

            <?php } ?>

            <?php if (isset($_GET["error"])) { ?>

                <div class="alert alert-danger alert-dismissible fade show">
                    Unable to delete property. Please try again.
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>

            <?php } ?>

            <div class="card content-card shadow-sm p-3">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Property Name</th>
                                <th>City</th>
                                <th>Price</th>
                                <th>Gender</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($result && $result->num_rows > 0) { ?>

                                <?php while ($property = $result->fetch_assoc()) { ?>

                                    <tr>

                                        <td>
                                            <?php echo (int)$property["id"]; ?>
                                        </td>

                                        <td>
                                            <img
                                                src="<?php echo htmlspecialchars($property["image"]); ?>"
                                                class="property-img"
                                                alt="Property">
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($property["name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($property["city"]); ?>
                                        </td>

                                        <td>
                                            ₹<?php echo number_format((float)$property["price"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($property["gender"]); ?>
                                        </td>

                                        <td>

                                            <!-- EDIT BUTTON -->
                                            <a href="edit-property.php?id=<?php echo (int)$property["id"]; ?>"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <!-- DELETE BUTTON -->
                                            <form method="POST"
                                                  action="delete-property.php"
                                                  style="display:inline;"
                                                  onsubmit="return confirm('Are you sure you want to delete this property?');">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?php echo (int)$property["id"]; ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        No properties found.
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
