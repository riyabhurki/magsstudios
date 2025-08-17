<?php
require_once "./db-creds.php";
session_start();

if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
}
$search = isset($_GET['search']) ? mysqli_real_escape_string($link, $_GET['search']) : '';
$sql = "SELECT * FROM trainee WHERE traineeName LIKE '%$search%' ORDER BY traineeName";
$result = mysqli_query($link, $sql);
$count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Admin Dashboard">
    <meta name="description" content="Mags Studios">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Mags Studios</title>
    <link rel="shortcut icon" href="../assets/images/0/logo/favicon/favicon.ico">

    <!-- Daterangepicker css -->
    <link rel="stylesheet" href="assets/vendor/daterangepicker/daterangepicker.css">

    <!-- Vector Map css -->
    <link rel="stylesheet" href="assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css">

    <!-- Theme Config Js -->
    <script src="assets/js/config.js"></script>

    <!-- App css -->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <script src="../assets/js/tinymce/tinymce.min.js"></script>
    <script>
        function view_redirect(a) {
            //alert(a);
            document.cookie = 'd_view_id=' + a;
            window.location = "./single-trainee-record.php";
        }

        function update_redirect(a) {
            //alert(a);
            document.cookie = 'd_update_id=' + a;
            window.location = "./update-script.php";
        }

        function delete_redirect(a) {
            if (confirm('Are you sure?')) {
                sessionStorage.setItem("deleteID", a);
                document.cookie = 'd_delete_id=' + a + '; path=/'; // <- this fixes it
                window.location = "./delete-script.php";
            } else {
                window.location = "./view-vacancy.php";
            }
        }

    </script>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php include './header.php' ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h2 class="mt-4 text-center text-black">View All Trainee Records</h2>
                                <p class="text-center text-muted">Total Trainees: <?php echo $count; ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                </div>
                <!-- container -->

            </div>
            <!-- content -->
            <div class="main">
                <div class="container-fluid row m-0 p-0 justify-content-center">
                    <!-- <div class='col-md-3'></div> -->
                    <div class="col-md-10 p-0">
                        <!-- <div class="mb-3 form-inputs p-3">
                                <input type="text" class="form-control rounded-pill" id="patient-name" placeholder="Search Vacancies">
                            </div> -->

                        <div class="form-inputs">
                            <form method="GET" action="" id="searchForm" class="d-flex gap-2 my-3">
                                <input type="text" class="form-control rounded-pill" name="search" id="searchInput"
                                    placeholder="Search Trainee"
                                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                <button type="submit" class="btn btn-primary rounded-pill">Search</button>
                            </form>
                        </div>
                        <?php

                        $search = isset($_GET['search']) ? mysqli_real_escape_string($link, $_GET['search']) : '';
                        $sql = "SELECT * FROM trainee WHERE traineeName LIKE '%$search%' ORDER BY traineeID DESC";

                        $result = mysqli_query($link, $sql);
                        $count = mysqli_num_rows($result);

                        if ($count > 0): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-hover text-center align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Trainee ID</th>
                                            <th>Trainee Name</th>
                                            <th>Age</th>
                                            <th>Current Weight (kg)</th>
                                            <th>Ideal Weight (kg)</th>
                                            <th>Plan Recommendation</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['traineeID']) ?></td>
                                                <td>
                                                    <a href="javascript:void(0);"
                                                        onclick="view_redirect(<?= $row['traineeID'] ?>)">
                                                        <?= htmlspecialchars($row['traineeName']) ?>
                                                    </a>
                                                </td>
                                                <td><?= htmlspecialchars($row['traineeAge']) ?></td>
                                                <td><?= htmlspecialchars($row['traineeCurrentWeight']) ?></td>
                                                <td><?= htmlspecialchars($row['traineeIdealWeight']) ?></td>
                                                <td><?= htmlspecialchars($row['traineeRequirement']) ?></td>
                                                <td>
                                                    <!-- <button class="btn btn-sm btn-primary"
                                                        onclick="view_redirect(<?= $row['traineeID'] ?>)">View</button> -->
                                                    <button class="btn btn-sm btn-warning"
                                                        onclick="update_redirect(<?= $row['traineeID'] ?>)">Update</button>
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="delete_redirect(<?= $row['traineeID'] ?>)">Delete</button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center my-4 text-muted">No results found.</p>
                        <?php endif; ?>




                    </div>
                    <div class='col-md-3'></div>
                </div>
            </div>

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-center">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> © Mags Studios - Developed by <b><a href="https://digimag.co.in"
                                    target="_blank">DigiMAG</a></b>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Daterangepicker js -->
    <script src="assets/vendor/daterangepicker/moment.min.js"></script>
    <script src="assets/vendor/daterangepicker/daterangepicker.js"></script>

    <!-- Apex Charts js -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>

    <!-- Vector Map js -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

    <!-- Dashboard App js -->
    <script src="assets/js/pages/dashboard.js"></script>


    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

    <script>
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');

        searchInput.addEventListener('input', function () {
            if (this.value.trim() === '') {
                // Automatically reload all data when input is cleared
                window.location.href = window.location.pathname;
            }
        });
    </script>

</body>

</html>