<?php
require_once "./db-creds.php";
session_start();

// Admin login check
// if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
//     header("Location: ./login.php");
//     exit();
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $created_at = date("Y-m-d H:i:s");
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (name, email, phone, password_hash, role, created_at)
              VALUES (?, ?, ?, ?, 'owner', ?)";
    $stmt = mysqli_prepare($link, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $password_hash, $created_at);

    if (mysqli_stmt_execute($stmt)) {
        echo '<script>alert("Owner created successfully!"); window.location.href="./view-owners.php";</script>';
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($link) . "'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Studio Owner | Admin Dashboard</title>
    <link href="assets/css/app.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <?php include "./header.php"; ?>

        <div class="content-page">
            <div class="content container-fluid">
                <h2 class="text-center my-4">Add Studio Owner</h2>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label text-dark"><b>Full Name</b></label>
                                <input type="text" name="name" class="form-control rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark"><b>Email</b></label>
                                <input type="email" name="email" class="form-control rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark"><b>Phone</b></label>
                                <input type="text" name="phone" class="form-control rounded-pill">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark"><b>Password</b></label>
                                <input type="password" name="password" class="form-control rounded-pill" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn text-white rounded-pill px-4 py-2" style="background-color: #14153c;">
                                    Create Owner
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <footer class="footer text-center">
                <div class="container-fluid">
                    <p>&copy; <?php echo date("Y"); ?> Mags Studios - Developed by <b><a href="https://digimag.co.in" target="_blank">DigiMAG</a></b></p>
                </div>
            </footer>
        </div>
    </div>

    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.min.js"></script>
</body>
</html>
