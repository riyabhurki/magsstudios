<?php
require_once "./db-creds.php";
session_start();

if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Admin Dashboard">
    <meta name="description" content="Mags Studios | Admin Dashboard">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Mags Studios | Admin Dashboard</title>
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
        function update_food_redirect(a) {
            //alert(a);
            document.cookie = 'd_update_food_id=' + a;
            window.location = "./update-food-script.php";
        }

        function delete_redirect(a) {
            if (confirm('Are you sure?')) {
                sessionStorage.setItem("deleteID", a);
                document.cookie = 'd_delete_id=' + a;
                window.location = "./delete-script.php";
            } else {
                window.location = "./view-vacancy.php";
            }
            // window.location = "http://communicare.infinityfreeapp.com/a-update-script.php";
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
                                <h2 class="mt-4 text-center text-black">Individual Trainee Record</h2>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                </div>
                <!-- container -->

            </div>
            <!-- content -->
            <div class="main">
                <div class="container-fluid row m-0 p-0">
                    <div class='col-md-3'></div>
                    <div class="col-md-6 p-0">
                        <?php
                        $viewfoodid = $_COOKIE['d_view_food_id'];
                        $sql = "SELECT * FROM food_items WHERE foodItemID=$viewfoodid";
                        $result = mysqli_query($link, $sql);
                        $count = mysqli_num_rows($result);

                        if ($count > 0) {
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

                                echo '<div class="form-inputs food-item-div my-3" style="background-color:white;border-radius: 25px">
                                        <a style="color:black; text-decoration:none">
                                            <div class="p-3">
                                                <p class="m-2 fs-4"><b>ID: </b> ' . $row["foodItemID"] . '</p>
                                                <p class="m-2 fs-4"><b>Name: </b> ' . $row["foodName"] . '</p>
                                                <p class="m-2 fs-4"><b>Quantity: </b> ' . $row["foodQuantity"] . ' g</p>
                                                <p class="m-2 fs-4"><b>Calories: </b> ' . $row["foodCalories"] . ' kcal</p>
                                                <p class="m-2 fs-4"><b>Protein: </b> ' . $row["foodProtein"] . ' g</p>
                                                <p class="m-2 fs-4"><b>Fat: </b> ' . $row["foodFat"] . ' g</p>
                                                <p class="m-2 fs-4"><b>Fiber: </b> ' . $row["foodFiber"] . ' g</p>
                                                <p class="m-2 fs-4"><b>Carbs: </b> ' . $row["foodCarbs"] . ' g</p>
                                                <br>
                                                <div class="pb-2 row" style="text-align:center">
                                                    <div class="col-6">
                                                        <button class="fs-4" style="background-color:white; border:none;" onclick="update_food_redirect(' . $row['foodItemID'] . ')">Update Record</button>
                                                    </div>
                                                    <div class="col-6">
                                                        <button class="fs-4" style="background-color:white; border:none;" onclick="delete_food_record(' . $row['foodItemID'] . ')">Delete Record</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>';
                            }
                        } else {
                            echo 'No results';
                        }
                        ?>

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
                            </script> © Mags Studios - Developed by <b><a href="https://digimag.co.in" target="_blank">DigiMAG</a></b>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

    <!-- Dashboard App js -->
    <script src="assets/js/pages/dashboard.js"></script>


    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

</body>

</html>