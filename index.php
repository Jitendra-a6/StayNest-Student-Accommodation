
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayNest - Student Accommodation</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Stay<span>Nest.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="properties.php">Find PG</a>
                </li>

                <!-- REACT PROPERTY LISTING LINK -->
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost:5173/">
                        React Properties
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="shortlist.php">Shortlist</a>
                </li>

                <?php if (isset($_SESSION["user_id"])) { ?>

                    <!-- DASHBOARD LINK -->
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="signup.php" class="btn btn-primary px-4">
                            Sign Up
                        </a>
                    </li>

                <?php } ?>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-tag">YOUR NEW HOME STARTS HERE</span>

            <h1>
                Find Your Perfect
                <span>Student Home.</span>
            </h1>

            <p>
                Discover comfortable, affordable and trusted PG
                accommodations near your college.
            </p>

            <a href="properties.php" class="btn btn-primary btn-lg mt-3">
                Explore PGs →
            </a>
        </div>
    </div>
</section>

<!-- SEARCH SECTION -->
<section class="search-section">
    <div class="container">
        <div class="search-box">
            <form action="properties.php" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">City</label>
                        <select name="city" class="form-select">
                            <option value="">Select City</option>
                            <option>Vadodara</option>
                            <option>Ahmedabad</option>
                            <option>Surat</option>
                            <option>Rajkot</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Monthly Budget</label>
                        <select name="budget" class="form-select">
                            <option value="">Any Budget</option>
                            <option value="5000">Under ₹5,000</option>
                            <option value="8000">Under ₹8,000</option>
                            <option value="12000">Under ₹12,000</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Any</option>
                            <option value="Male">Boys</option>
                            <option value="Female">Girls</option>
                            <option value="Any">Any</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Search PG
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>

<!-- PROPERTY SECTION -->
<section class="properties-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="small-heading">EXPLORE ACCOMMODATION</span>
                <h2>Popular PG Properties</h2>
                <p>Find a place that feels like home.</p>
            </div>

            <a href="properties.php" class="view-all">
                View All Properties →
            </a>
        </div>

        <div class="row g-4">

            <!-- PROPERTY 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="property-card">

                    <img
                        src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800"
                        alt="Student hostel room"
                        class="property-image">

                    <div class="property-content">
                        <span class="property-type">Boys PG</span>

                        <h5>Comfort Living PG</h5>

                        <p class="location">📍 Vadodara, Gujarat</p>

                        <div class="property-info">
                            <span>🛏️ Shared Room</span>
                            <span>⭐ 4.5</span>
                        </div>

                        <div class="property-footer">
                            <h5>₹5,500 <small>/ month</small></h5>
                            <a href="property-details.php" class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROPERTY 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="property-card">

                    <img
                        src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800"
                        alt="Modern accommodation bedroom"
                        class="property-image">

                    <div class="property-content">
                        <span class="property-type girls">Girls PG</span>

                        <h5>Green Valley Residency</h5>

                        <p class="location">📍 Ahmedabad, Gujarat</p>

                        <div class="property-info">
                            <span>🛏️ Private Room</span>
                            <span>⭐ 4.7</span>
                        </div>

                        <div class="property-footer">
                            <h5>₹8,000 <small>/ month</small></h5>
                            <a href="property-details.php" class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROPERTY 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="property-card">

                    <img
                        src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800"
                        alt="Comfortable student bedroom"
                        class="property-image">

                    <div class="property-content">
                        <span class="property-type">Boys PG</span>

                        <h5>Student Comfort House</h5>

                        <p class="location">📍 Surat, Gujarat</p>

                        <div class="property-info">
                            <span>🛏️ Double Sharing</span>
                            <span>⭐ 4.3</span>
                        </div>

                        <div class="property-footer">
                            <h5>₹6,000 <small>/ month</small></h5>
                            <a href="property-details.php" class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="features-section">
    <div class="container text-center">
        <span class="small-heading">WHY STAYNEST?</span>
        <h2>Finding Your Home Made Easier</h2>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🏠</div>
                    <h5>Multiple Properties</h5>
                    <p>Explore different PG accommodations in one place.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h5>Easy Search</h5>
                    <p>Find accommodation according to your budget and city.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">❤️</div>
                    <h5>Save Your Favourites</h5>
                    <p>Shortlist properties you are interested in.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container text-center">
        <h3>Stay<span>Nest.</span></h3>
        <p>Find your space. Build your future.</p>
        <p class="copyright">
            © 2026 StayNest. All Rights Reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
