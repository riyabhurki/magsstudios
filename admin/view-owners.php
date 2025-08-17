<?php
require_once "./db-creds.php";
session_start();

// if (!isset($_SESSION['admin-login'])) { header("Location: ./login.php"); exit(); }

$result = mysqli_query($link, "SELECT * FROM users WHERE role = 'owner'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Owners | Admin Dashboard</title>
    <link href="assets/css/app.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <?php include "./header.php"; ?>

        <div class="content-page">
            <div class="content container-fluid">
                <h2 class="text-center my-4">Studio Owners</h2>
                <div class="mb-3 text-end">
                    <a href="add-owner.php" class="btn btn-dark rounded-pill px-4">+ Add Owner</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td>
                                        <a href="edit-owner.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete-owner.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <tr><td colspan="5" class="text-center">No owners found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
