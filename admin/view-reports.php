<?php
require_once "./db-creds.php";
session_start();

if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
}

// Handle search parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($link, $_GET['search']) : '';

// Query to get Nutrition Plans from both tables combined with trainee names
$sql = "
    (SELECT dp.planID AS id, dp.traineeName, dp.traineeID, 'Method 1' AS method, dp.createdAt, dp.planID AS original_id, 'diet_plans' AS source_table 
    FROM diet_plans dp 
    WHERE dp.traineeName LIKE '%$search%')
    UNION
    (SELECT dp2.planID AS id, dp2.traineeName, dp2.traineeID, 'Method 2' AS method, dp2.createdAt, dp2.planID AS original_id, 'diet_plans_method2' AS source_table 
    FROM diet_plans_method2 dp2 
    WHERE dp2.traineeName LIKE '%$search%')
    ORDER BY createdAt DESC
";


$result = mysqli_query($link, $sql);
$count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Nutrition Plans">
    <meta name="description" content="Mags Studios">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Mags Studios - Nutrition Plans</title>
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
        function view_redirect(id, source, traineeID) {
            document.cookie = 'd_view_plan_id=' + id;
            document.cookie = 'd_view_plan_source=' + source;
            document.cookie = 'd_view_trainee_id=' + traineeID;
            window.location = "./single-trainee-reports.php";
        }


        function update_redirect(planId, traineeId, method) {
            fetch('./set-diet-session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    planId: planId,
                    traineeId: traineeId,
                    method: method
                })
            })
                .then(response => response.text())
                .then(url => {
                    if (url === 'error') {
                        alert('Unknown calculation method');
                    } else {
                        window.location.href = url;
                    }
                })
                .catch(err => {
                    alert('Failed to set session and redirect.');
                    console.error(err);
                });
        }


        function delete_redirect(id, source) {
            if (confirm('Are you sure you want to delete this Nutrition Plan?')) {
                document.cookie = 'd_delete_plan_id=' + id;
                document.cookie = 'd_delete_plan_source=' + source;
                window.location = "./delete-diet-plan.php";
            } else {
                window.location = "./view-reports.php";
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
                                <h2 class="mt-4 text-center text-black">Nutrition Plans</h2>
                                <p class="text-center text-muted">Total Nutrition Plans: <?php echo $count; ?></p>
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
                    <div class="col-md-10 p-0">
                        <div class="form-inputs">
                            <form method="GET" action="" id="searchForm" class="d-flex gap-2 my-3">
                                <input type="text" class="form-control rounded-pill" name="search" id="searchInput"
                                    placeholder="Search by Trainee Name"
                                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                <button type="submit" class="btn btn-primary rounded-pill">Search</button>
                            </form>
                        </div>

                        <?php if ($count > 0): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-hover text-center align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Trainee ID</th>
                                            <th>Trainee Name</th>
                                            <th>Method</th>
                                            <th>Created On</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['traineeID']) ?></td>
                                                <td><?= htmlspecialchars($row['traineeName']) ?></td>
                                                <td><?= htmlspecialchars($row['method']) ?></td>
                                                <td><?= date('d M, Y - h:i A', strtotime($row['createdAt'])) ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary"
                                                        onclick="view_redirect('<?= $row['original_id'] ?>', '<?= $row['source_table'] ?>', '<?= $row['traineeID'] ?>')">View</button>

                                                    <button class="btn btn-sm btn-warning"
                                                        onclick="update_redirect('<?= $row['original_id'] ?>', '<?= $row['traineeID'] ?>', '<?= $row['method'] ?>')">
                                                        Update
                                                    </button>


                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="delete_redirect('<?= $row['original_id'] ?>', '<?= $row['source_table'] ?>')">Delete</button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center my-4 text-muted">No Nutrition Plans found.</p>
                        <?php endif; ?>

                    </div>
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