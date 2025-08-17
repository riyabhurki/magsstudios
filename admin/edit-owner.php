<?php
require_once "./db-creds.php";
session_start();

$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM users WHERE id = '$id' AND role = 'owner'");
$owner = mysqli_fetch_assoc($result);

if (!$owner) {
    echo "<script>alert('Owner not found'); window.location.href='view-owners.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Owner | Admin Dashboard</title>
    <link href="assets/css/app.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include "./header.php"; ?>

    <div class="content-page">
        <div class="content container-fluid">
            <h2 class="text-center my-4">Edit Owner</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form method="POST" action="update-owner.php">
                        <input type="hidden" name="id" value="<?= $owner['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label text-dark"><b>Full Name</b></label>
                            <input type="text" name="name" class="form-control rounded-pill" value="<?= $owner['name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark"><b>Email</b></label>
                            <input type="email" name="email" class="form-control rounded-pill" value="<?= $owner['email'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark"><b>Phone</b></label>
                            <input type="text" name="phone" class="form-control rounded-pill" value="<?= $owner['phone'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark"><b>New Password (optional)</b></label>
                            <input type="password" name="password" class="form-control rounded-pill">
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn text-white rounded-pill px-4 py-2" style="background-color: #14153c;">Update Owner</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer class="footer text-center">
            <div class="container-fluid">
                <p>&copy; <?= date("Y") ?> Mags Studios - Developed by <b><a href="https://digimag.co.in" target="_blank">DigiMAG</a></b></p>
            </div>
        </footer>
    </div>
</div>
</body>
</html>
