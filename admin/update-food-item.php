<?php

require_once './db-creds.php';

$update_food_id = $_COOKIE['d_update_food_id'];

$sql2 = "SELECT * FROM food_items WHERE foodItemID=$update_food_id";
$result2 = mysqli_query($link, $sql2);
if (mysqli_query($link, $sql2)) {
    $row2 = mysqli_fetch_array($result2, MYSQLI_ASSOC);
} else {
    echo 'Error: ' . $sql2 . '<br>' . mysqli_error($link);
}

$update_foodItemName = $row2['foodName'];
$update_foodQuantity = $row2['foodQuantity'];
$update_foodUnit = isset($row2['foodUnit']) ? $row2['foodUnit'] : 'gms';
$update_foodItemCalories = $row2['foodCalories'];
$update_foodItemProtein = $row2['foodProtein'];
$update_foodItemFat = $row2['foodFat'];
$update_foodItemFiber = $row2['foodFiber'];
$update_foodItemCarbs = $row2['foodCarbs'];
$update_foodItemNetCarbs = isset($row2['foodNetCarbs']) ? $row2['foodNetCarbs'] : ''; // <-- Added
$update_foodLink = $row2['foodLink'];
$update_foodNote = $row2['foodNote'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $u_foodItemName = $_POST['food-name'];
    $u_foodQuantity = $_POST['food-quantity'];
    $u_foodItemCalories = $_POST['food-calories'];
    $u_foodItemProtein = $_POST['food-protein'];
    $u_foodItemFat = $_POST['food-fat'];
    $u_foodItemFiber = $_POST['food-fiber'];
    $u_foodItemCarbs = $_POST['food-carbs'];
    $u_foodItemNetCarbs = $_POST['food-net-carbs']; // <-- Added
    $u_foodUnit = $_POST['food-unit'];
    $u_foodLink = $_POST['food-link'];
    $u_foodNote = $_POST['food-note'];


    $sql = "UPDATE food_items 
            SET foodName = '$u_foodItemName',
                foodQuantity = '$u_foodQuantity',
                foodCalories = '$u_foodItemCalories',
                foodProtein = '$u_foodItemProtein',
                foodFat = '$u_foodItemFat',
                foodFiber = '$u_foodItemFiber',
                foodCarbs = '$u_foodItemCarbs',
                foodNetCarbs = '$u_foodItemNetCarbs',  -- Added
                foodUnit = '$u_foodUnit',
                foodLink = '$u_foodLink',
                foodNote = '$u_foodNote'                
            WHERE foodItemID = $update_food_id";

    if (mysqli_query($link, $sql)) {
        echo '<script>
                alert("Record Updated Successfully!");
                window.location="./view-all-food-items.php";
              </script>';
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
                                <h2 class="my-4 text-center text-black">Update Food Record</h2>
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
                            <!-- Food Name -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="food-name" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Food Name</b></label>
                                <input type="text" class="form-control rounded-pill" id="food-name" name="food-name"
                                    placeholder="Enter Food Name" value="<?php echo $update_foodItemName; ?>" required>
                            </div>

                            <!-- Food Quantity -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-quantity" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Quantity</b></label>
                                <div class="d-flex">
                                    <input type="number" class="form-control rounded-pill me-2" id="food-quantity"
                                        name="food-quantity" placeholder="Enter Quantity"
                                        value="<?php echo $update_foodQuantity; ?>" required>
                                    <select class="form-select rounded-pill" id="food-unit" name="food-unit" required>
                                        <!-- <option value="Unit" <?php echo ($update_foodUnit == 'Unit') ? 'selected' : ''; ?>>
                                    Unit</option> -->
                                        <option value="gms" <?php echo ($update_foodUnit == 'gms') ? 'selected' : ''; ?>>
                                            gms</option>
                                        <option value="oz" <?php echo ($update_foodUnit == 'oz') ? 'selected' : ''; ?>>oz
                                        </option>
                                        <option value="pc" <?php echo ($update_foodUnit == 'pc') ? 'selected' : ''; ?>>pc
                                        </option>
                                        <option value="ml" <?php echo ($update_foodUnit == 'ml') ? 'selected' : ''; ?>>ml
                                        </option>
                                        <option value="litre" <?php echo ($update_foodUnit == 'litre') ? 'selected' : ''; ?>>litre</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Protein -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-protein" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Protein (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-protein"
                                    name="food-protein" placeholder="Enter Protein Content"
                                    value="<?php echo $update_foodItemProtein; ?>" required step="any">
                            </div>

                            <!-- Fat -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-fat" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Fat
                                        (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-fat" name="food-fat"
                                    placeholder="Enter Fat Content" value="<?php echo $update_foodItemFat; ?>" required
                                    step="any">
                            </div>

                            <!-- Carbs -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-carbs" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Total Carbs (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-carbs" name="food-carbs"
                                    placeholder="Enter Carbs Content" value="<?php echo $update_foodItemCarbs; ?>"
                                    required step="any">
                            </div>

                            <!-- Fiber -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-fiber" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Fiber (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-fiber" name="food-fiber"
                                    placeholder="Enter Fiber Content"
                                    value="<?php echo isset($update_foodItemFiber) ? $update_foodItemFiber : ''; ?>"
                                    required step="any">
                            </div>

                            <!-- Net Carbs -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-net-carbs" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Net Carbs (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-net-carbs"
                                    name="food-net-carbs" placeholder="Enter Net Carbs Content"
                                    value="<?php echo isset($update_foodItemNetCarbs) ? $update_foodItemNetCarbs : ''; ?>"
                                    required step="any" readonly>
                            </div>


                            <!-- Calories -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-calories" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Calories</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-calories"
                                    name="food-calories" placeholder="Enter Calories"
                                    value="<?php echo $update_foodItemCalories; ?>" required>
                            </div step="any">

                            <!-- Link -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-link" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Link</b></label>
                                <input type="text" class="form-control rounded-pill" id="food-link"
                                    name="food-link" placeholder="Enter Link"
                                    value="<?php echo $update_foodLink; ?>" >
                            </div step="any">

                            <!-- note -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="food-note" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Composition</b></label>
                                <textarea name="food-note"
                                    id="food-note"><?php echo htmlspecialchars($update_foodNote); ?></textarea>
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
            const planRequirement = document.getElementById("trainee-requirement");
            const calorieRecommendation = document.getElementById("trainee-calorie-recommendation");
            const heightInput = document.getElementById("trainee-height");
            const genderInput = document.getElementById("trainee-gender");
            const idealWeightInput = document.getElementById("trainee-ideal-weight");

            // Map plan requirements to their respective calorie values
            const calorieValues = {
                "super-deficit": 1160,
                "deficit": 1450,
                "maintenance": 1740,
                "surplus": 2030,
                "surplus-40": 2320,
                "super-surplus": 2610
            };

            // Auto-fill calorie recommendation when plan is selected
            planRequirement.addEventListener("change", function () {
                const selectedPlan = planRequirement.value;
                if (calorieValues[selectedPlan]) {
                    calorieRecommendation.value = calorieValues[selectedPlan];
                } else {
                    calorieRecommendation.value = "";
                }
            });

            // Auto-calculate ideal weight based on height and gender
            function calculateIdealWeight() {
                const height = parseInt(heightInput.value);
                const gender = genderInput.value;

                if (!isNaN(height) && (gender === "male" || gender === "female")) {
                    idealWeightInput.value = gender === "male" ? height - 100 : height - 105;
                } else {
                    idealWeightInput.value = "";
                }
            }

            heightInput.addEventListener("input", calculateIdealWeight);
            genderInput.addEventListener("change", calculateIdealWeight);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const carbsInput = document.getElementById('food-carbs');
            const fiberInput = document.getElementById('food-fiber');
            const netCarbsInput = document.getElementById('food-net-carbs');

            function updateNetCarbs() {
                const carbs = parseFloat(carbsInput.value) || 0;
                const fiber = parseFloat(fiberInput.value) || 0;
                const netCarbs = carbs - fiber;
                netCarbsInput.value = netCarbs.toFixed(2);
            }

            carbsInput.addEventListener('input', updateNetCarbs);
            fiberInput.addEventListener('input', updateNetCarbs);

            // Initialize on page load
            updateNetCarbs();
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