
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Process logout only after confirmation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: ../login.php?logged_out=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Logout - StayNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 p-4 text-center" style="max-width: 450px; width: 100%;">

        <h3 class="fw-bold mb-3">Confirm Logout</h3>

        <p class="text-muted">
            Are you sure you want to log out of your StayNest Admin Account?
        </p>

        <form method="POST">
            <button type="submit" class="btn btn-danger w-100 mb-2">
                Yes, Logout
            </button>
        </form>

        <a href="index.php" class="btn btn-outline-secondary w-100">
            Cancel
        </a>

    </div>

</div>

</body>
</html>
