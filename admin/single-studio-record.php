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
        function update_redirect(a) {
            //alert(a);
            document.cookie = 'd_update_id=' + a;
            window.location = "./update-studio-script.php";
        }

        function delete_redirect(a) {
            if (confirm('Are you sure you want to delete this studio?')) {
                sessionStorage.setItem("deleteID", a);
                document.cookie = 'd_delete_id=' + a;
                window.location = "./delete-studio-script.php";
            } else {
                window.location = "./view-all-studios.php";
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
                                <h2 class="mt-4 text-center text-black">Individual Studio Record</h2>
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
                    <div class='col-md-2'></div>
                    <div class="col-md-8 p-0">
                        <?php
                        $viewid = $_COOKIE['d_view_id'];
                        $sql = "SELECT * FROM studios WHERE id=$viewid";
                        $result = mysqli_query($link, $sql);
                        $count = mysqli_num_rows($result);

                        if ($count > 0) {
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

                                echo '<div class="form-inputs patient-div my-3" style="background-color:white;border-radius: 25px">
                                            <a style="color:black; text-decoration:none">
                                                <div class="p-3">
                                                    <p class="m-2 fs-4"><b>Studio ID: </b> ' . $row["id"] . '</p>
                                                    <p class="m-2 fs-4"><b>Studio Name: </b> ' . $row["studio_name"] . '</p>
                                                    <p class="m-2 fs-4"><b>Company Name: </b> ' . $row["company_name"] . '</p>
                                                    <p class="m-2 fs-4"><b>Owner ID: </b> ' . $row["owner_id"] . '</p>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Address Information</b></h5>
                                                    <p class="m-2 fs-5"><b>Address Line 1: </b> ' . $row["address_line1"] . '</p>
                                                    <p class="m-2 fs-5"><b>Address Line 2: </b> ' . $row["address_line2"] . '</p>
                                                    <p class="m-2 fs-5"><b>City: </b> ' . $row["city"] . '</p>
                                                    <p class="m-2 fs-5"><b>State: </b> ' . $row["state"] . '</p>
                                                    <p class="m-2 fs-5"><b>Country: </b> ' . $row["country"] . '</p>
                                                    <p class="m-2 fs-5"><b>Postal Code: </b> ' . $row["postal_code"] . '</p>
                                                    <p class="m-2 fs-5"><b>Latitude: </b> ' . $row["latitude"] . '</p>
                                                    <p class="m-2 fs-5"><b>Longitude: </b> ' . $row["longitude"] . '</p>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Studio Specifications</b></h5>
                                                    <p class="m-2 fs-5"><b>Area: </b> ' . $row["area_sqft"] . ' sqft</p>
                                                    <p class="m-2 fs-5"><b>Ceiling Height: </b> ' . $row["ceiling_height_ft"] . ' ft</p>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Features</b></h5>
                                                    <div class="m-2 fs-5" style="text-align: justify;">' . nl2br(htmlspecialchars($row["features"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Rooms Details</b></h5>
                                                    <div class="m-2 fs-5" style="text-align: justify;">' . nl2br(htmlspecialchars($row["rooms_details"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Pricing Details</b></h5>
                                                    <div class="m-2 fs-5" style="text-align: justify;">' . nl2br(htmlspecialchars($row["pricing_details"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Add-ons Details</b></h5>
                                                    <div class="m-2 fs-5" style="text-align: justify;">' . nl2br(htmlspecialchars($row["addons_details"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Media</b></h5>
                                                    <p class="m-2 fs-5"><b>Photo URLs: </b> ' . $row["photo_urls"] . '</p>
                                                    <p class="m-2 fs-5"><b>Video URLs: </b> ' . $row["video_urls"] . '</p>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Availability & Terms</b></h5>
                                                    <div class="m-2 fs-5"><b>Availability Criteria: </b><br>' . nl2br(htmlspecialchars($row["availability_criteria"])) . '</div>
                                                    <div class="m-2 fs-5"><b>Time Slot Options: </b><br>' . nl2br(htmlspecialchars($row["time_slot_options"])) . '</div>
                                                    <div class="m-2 fs-5"><b>Default Timings: </b><br>' . nl2br(htmlspecialchars($row["default_timings"])) . '</div>
                                                    <div class="m-2 fs-5"><b>Exceptions: </b><br>' . nl2br(htmlspecialchars($row["exceptions"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <h5 class="text-primary mb-3"><b>Terms & Conditions</b></h5>
                                                    <div class="m-2 fs-5" style="text-align: justify;">' . nl2br(htmlspecialchars($row["terms_conditions"])) . '</div>
                                                    
                                                    <hr class="my-3">
                                                    <p class="m-2 fs-5"><b>Created At: </b> ' . date('d M Y, h:i A', strtotime($row["created_at"])) . '</p>
                                                    
                                                    <br>
                                                    <div class="pb-2 row" style="text-align:center">
                                                        <div class="col-6"><button class="btn btn-warning fs-5 px-4 py-2" onclick="update_redirect(' . $row['id'] . ')">Update Record</button></div>
                                                        <div class="col-6"><button class="btn btn-danger fs-5 px-4 py-2" onclick="delete_redirect(' . $row['id'] . ')">Delete Record</button></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>';
                            }
                        } else {
                            echo '<div class="text-center my-5">
                                    <h4 class="text-muted">No Studio Record Found</h4>
                                    <p class="text-muted">The requested studio record could not be found.</p>
                                    <a href="./view-all-studios.php" class="btn btn-primary">Back to All Studios</a>
                                  </div>';
                        }
                        ?>

                    </div>
                    <div class='col-md-2'></div>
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