<?php
require_once "./db-creds.php";
session_start();

if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve form inputs
    $traineeName = $_POST["trainee-name"];
    $traineeEmail = $_POST["trainee-email"];
    $traineePhone = $_POST["trainee-phone"];
    $traineeAge = $_POST["trainee-age"];
    $traineeGender = $_POST["trainee-gender"];
    $traineeHeight = $_POST["trainee-height"];
    $traineeCurrentWeight = $_POST["trainee-current-weight"];
    $traineeIdealWeight = $_POST["trainee-ideal-weight"];
    $traineeRequirement = $_POST["trainee-requirement"];
    $traineeFoodPreference = $_POST["trainee-food-preference"];


    // Calculate Ideal Body Weight (IBW)
    $ibw = ($traineeGender === 'male') ? $traineeHeight - 100 : $traineeHeight - 105;

    // Map plan to calorie multiplier
    $planMultipliers = [
        'super-deficit' => 20,
        'deficit' => 25,
        'maintenance' => 30,
        'surplus' => 35,
        'surplus-40' => 40,
        'super-surplus' => 45
    ];

    // Calculate daily calorie recommendation
    $dailyCalorie = isset($planMultipliers[$traineeRequirement]) ? $ibw * $planMultipliers[$traineeRequirement] : 0;



    // Insert data into the database
    $sql = "INSERT INTO trainee (
    traineeName, traineeEmail, traineePhone, traineeAge, traineeGender, traineeHeight, 
    traineeCurrentWeight, traineeIdealWeight, traineeRequirement, traineeDailyCalorieRecommendation, traineeFoodPreference
) VALUES (
    '$traineeName', '$traineeEmail', '$traineePhone', '$traineeAge', '$traineeGender', '$traineeHeight', 
    '$traineeCurrentWeight', '$traineeIdealWeight', '$traineeRequirement', '$dailyCalorie', '$traineeFoodPreference'
)";



    if (mysqli_query($link, $sql)) {
        echo '<script>alert("Trainee record inserted successfully!"); window.location.href="./view-all-trainee-records.php";</script>';
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($link) . "'); window.history.back();</script>";
    }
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: [
                'a11ychecker', 'advlist', 'advcode', 'advtable', 'autolink', 'checklist', 'export',
                'lists', 'link', 'image', 'charmap', 'preview', 'anchor', 'searchreplace', 'visualblocks',
                'powerpaste', 'fullscreen', 'formatpainter', 'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'bold italic alignleft aligncenter alignright alignjustify ' +
                'bullist numlist checklist outdent indent | code table help',
            menubar: false,
            statusbar: false,
            height: 300
        });
    </script>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php include "./header.php" ?>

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
                                <h2 class="my-4 text-center text-black">Add Trainee Record</h2>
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
                        <form class="row px-2 pb-5 pt-0" action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>'
                            method='POST'>

                            <!-- Trainee Name -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="trainee-name" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Name</b></label>
                                <input type="text" class="form-control rounded-pill" id="trainee-name"
                                    name="trainee-name" placeholder="Enter Full Name">
                            </div>

                            <!-- Trainee Email -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-email" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Email</b></label>
                                <input type="email" class="form-control rounded-pill" id="trainee-email"
                                    name="trainee-email" placeholder="Enter Email ID">
                            </div>

                            <!-- Trainee Phone No. -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-phone" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Phone Number</b></label>
                                <input type="text" class="form-control rounded-pill" id="trainee-phone"
                                    name="trainee-phone" placeholder="Enter Phone Number" maxlength="10"
                                    pattern="[1-9]{1}[0-9]{9}">
                            </div>

                            <!-- Trainee Age -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-age" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Age (in years)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-age"
                                    name="trainee-age" placeholder="Enter Age">
                            </div>

                            <!-- Trainee Gender -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-gender" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">Trainee Gender</label>
                                <select class="form-control rounded-pill" name="trainee-gender" id="trainee-gender"
                                    required>
                                    <option value="" selected disabled>Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>

                            <!-- Trainee Height -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-height" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Height (in cm)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-height"
                                    name="trainee-height" placeholder="Enter Height">
                            </div>


                            <!-- Trainee Current Weight -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-current-weight" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Current Weight (in
                                        kg)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-current-weight"
                                    name="trainee-current-weight" placeholder="Enter Current Weight" step="0.01">
                            </div>

                            <!-- Trainee Ideal Weight -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-ideal-weight" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Ideal Weight (in kg)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-ideal-weight"
                                    name="trainee-ideal-weight" placeholder="Enter Ideal Weight" readonly step="0.01">
                            </div>

                            <!-- Trainee Plan Requirement -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-requirement" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">Trainee Plan Requirement</label>
                                <select class="form-control rounded-pill" name="trainee-requirement"
                                    id="trainee-requirement" required>
                                    <option value="" selected disabled>Select Plan</option>
                                    <option value="super-deficit">Super Deficit (IBW*20)</option>
                                    <option value="deficit">Calories Deficit (IBW*25)</option>
                                    <option value="maintenance">Maintenance (IBW*30)</option>
                                    <option value="surplus">Surplus (IBW*35)</option>
                                    <option value="surplus-40">Surplus 40 (IBW*40)</option>
                                    <option value="super-surplus">Super Surplus 45 (IBW*45)</option>
                                </select>
                            </div>

                            <!-- Food Preference -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-food-preference" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">
                                    <b>Food Preference</b>
                                </label>
                                <select class="form-control rounded-pill" name="trainee-food-preference"
                                    id="trainee-food-preference" required>
                                    <option value="" selected disabled>Select Preference</option>
                                    <option value="veg">Veg</option>
                                    <option value="non-veg">Non-Veg</option>
                                </select>
                            </div>



                            <div style="text-align:center" class="form-inputs">
                                <button type="submit" class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%;background-color: #14153c;">Submit</button>
                            </div>
                        </form>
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
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const heightInput = document.getElementById("trainee-height");
            const genderInput = document.getElementById("trainee-gender");
            const idealWeightInput = document.getElementById("trainee-ideal-weight");


            // Auto-calculate ideal weight based on height and gender
            function calculateIdealWeight() {
                const height = parseFloat(heightInput.value);
                const gender = genderInput.value;

                if (!isNaN(height) && (gender === "male" || gender === "female")) {
                    idealWeightInput.value = gender === "male"
                        ? (height - 100)
                        : (height - 105);
                } else {
                    idealWeightInput.value = "";
                }
            }


            // Event listeners
            heightInput.addEventListener("input", calculateIdealWeight);
            genderInput.addEventListener("change", calculateIdealWeight);
        });
    </script>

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

</body>

</html>