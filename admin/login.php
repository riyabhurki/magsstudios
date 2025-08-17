<?php
require_once "./db-creds.php";
session_start();

// Turn on all errors except warnings and notices
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);

$email = $password = $role = '';

// Redirect if already logged in
if (!empty($_SESSION['admin-login'])) {
    header("Location: ./add-studios.php");
    exit();
}
if (!empty($_SESSION['owner-login'])) {
    header("Location: ./add-studios.php");
    exit();
}
if (!empty($_SESSION['user-login'])) {
    header("Location: ./user-dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($link, $_POST['email']);
    $password = mysqli_real_escape_string($link, $_POST['password']);
    $role     = mysqli_real_escape_string($link, $_POST['role']);

    // Simple plaintext check; replace with password_verify() if you store hashes
    $sql = "
      SELECT id 
      FROM users 
      WHERE email = '$email' 
        AND password_hash = '$password' 
        AND role = '$role'
      LIMIT 1
    ";
    $result = mysqli_query($link, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        // Set session based on role
        if ($role === 'admin') {
            $_SESSION['admin-login'] = true;
            header("Location: ./add-studios.php");
        } elseif ($role === 'owner') {
            $_SESSION['owner-login'] = true;
            header("Location: ./add-studios.php");
        } else {
            $_SESSION['user-login'] = true;
            header("Location: ./user-dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid credentials or role selection');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mag Studios | Sign In</title>
    <link href="assets/css/app.min.css" rel="stylesheet" />
</head>

<body style="background: url('assets/images/0utility/login-bg.jpg') no-repeat center/cover;">
    <main class="d-flex align-items-center vh-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card p-4" style="background: rgba(255, 255, 255, 0.84); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(3.4px); -webkit-backdrop-filter: blur(3.4px); border: 1px solid rgba(253, 253, 253, 0.3);">
                        <h1 class="text-center fw-bold mb-3">Mags Studios</h1>
                        <h3 class="text-center mb-2">Sign In</h3>
                        <p class="text-center mb-4">
                            Choose your role and enter your credentials.
                        </p>
                        <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                            <div class="mb-3">
                                <label for="role" class="form-label">Login as</label>
                                <select name="role" id="role" class="form-select" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="customer" <?= $role === 'customer' ? 'selected' : ''; ?>>Normal User</option>
                                    <option value="owner" <?= $role === 'owner' ? 'selected' : ''; ?>>Studio Owner</option>
                                    <option value="admin" <?= $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control rounded-pill"
                                    placeholder="you@example.com"
                                    value="<?= htmlspecialchars($email); ?>"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control rounded-pill"
                                    placeholder="Enter your password"
                                    required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary rounded-pill">
                                    <i class="ri-login-circle-fill me-1"></i>
                                    <span class="fw-bold">Log In</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Vendor JS -->
    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.min.js"></script>
</body>

</html>