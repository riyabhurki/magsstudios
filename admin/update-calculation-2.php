<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
    exit();
}

// Check if the session has trainee ID and plan ID
$traineeID = isset($_SESSION['diet_trainee_id']) ? $_SESSION['diet_trainee_id'] : null;
$planID = isset($_SESSION['diet_plan_id']) ? $_SESSION['diet_plan_id'] : null;

if (!$traineeID || !$planID) {
    echo "Missing trainee or plan ID.";
    exit();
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

    <style>
        .bg-success {
            background-color: green !important;
        }

        #foodTable {
            table-layout: fixed;
            /* Fixes column widths */
            width: 100%;
            /* Full width */
        }

        /* Set relative widths for columns */
        #foodTable thead th {
            /* Adjust widths roughly */
        }

        #foodTable thead th:nth-child(2) {
            width: 15%;
        }

        /* Food Name */
        #foodTable thead th:nth-child(3) {
            width: 20%;
        }

        /* Food Link */
        #foodTable thead th:nth-child(1) {
            width: 10%;
        }

        #foodTable thead th:nth-child(2),
        #foodTable thead th:nth-child(4),
        #foodTable thead th:nth-child(5),
        #foodTable thead th:nth-child(6) {
            width: 10%;
            /* Quantity, Protein, Fat, Carbs */
        }

        #foodTable thead th:nth-child(7) {
            width: 15%;
        }

        /* Action */

        /* For the Food Link cell: truncate long text with ellipsis */
        #foodTable tbody td:nth-child(3) {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            display: block;
            /* needed for ellipsis on td */
        }

        #supplementDataTable {
            table-layout: fixed;
            /* Fixes column widths */
            width: 100%;
            /* Full width */
        }

        /* Set relative widths for columns */
        #supplementDataTable thead th {
            /* Adjust widths roughly */
        }

        #supplementDataTable thead th:nth-child(1) {
            width: 10%;
        }

        /* Food Name */
        #supplementDataTable thead th:nth-child(7) {
            width: 20%;
        }

        #supplementDataTable thead th:nth-child(2) {
            width: 20%;
        }

        /* Food Link */
        #supplementDataTable thead th:nth-child(3),
        #supplementDataTable thead th:nth-child(4),
        #supplementDataTable thead th:nth-child(5),
        #supplementDataTable thead th:nth-child(6) {
            width: 13%;
            /* Quantity, Protein, Fat, Carbs */
        }

        #supplementDataTable thead th:nth-child(8) {
            width: 20%;
        }


        /* For the Food Link cell: truncate long text with ellipsis */
        #supplementDataTable tbody td:nth-child(7) {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            display: block;
        }
    </style>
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
                                <h2 class="my-4 text-center text-black">Calculation Method 2 - Multiple Based Nutrients
                                </h2>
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
                    <div class="col-md-8">
                        <form class="row px-2 pb-5 pt-0" action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>'
                            method='POST' id="calculation-2">

                            <!-- Trainee ID -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="traineeID" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Enter Trainee ID</b></label>
                                <div class="d-flex">
                                    <!-- Auto-fill the trainee ID field -->
                                    <input type="number" class="form-control w-75 rounded-pill me-2" id="traineeID"
                                        value="<?php echo $traineeID; ?>" placeholder="Enter Trainee ID" required>

                                    <!-- Button to fetch trainee details -->
                                    <button type="button" onclick="fetchTraineeDetails()"
                                        class="btn w-25 rounded-pill text-white"
                                        style="background-color: #14153c;">Fetch</button>
                                </div>
                            </div>

                            <!-- Hidden input for the plan ID -->
                            <input type="hidden" id="planID" value="<?php echo $planID; ?>">

                            <div style="background-color:white;border-radius: 25px" class="px-3">

                                <!-- Trainee Details -->
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Trainee Details</b></h3>
                                <br>
                                <p class="fs-4">Name: <span id="traineeName"></span></p>
                                <!-- <p class="fs-4">Nutrition Plan: <span id="traineeRequirement"></span></p>
                                <p class="fs-4">Current Weight: <span id="traineeCurrentWeight">0</span> kg</p>
                                <p class="fs-4">Ideal Weight: <span id="traineeIdealWeight">0</span> kg</p> -->

                                <!-- Nutrient Multiple Input -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Nutrient Multiple Values</b>
                                </h3>
                                <br>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="proteinMultiple" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Protein Multiple</b></label>
                                        <input type="number" class="form-control rounded-pill" id="proteinMultiple"
                                            placeholder="Enter value" min="0" step="0.1" value="1.5">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="fatMultiple" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Fat Multiple</b></label>
                                        <input type="number" class="form-control rounded-pill" id="fatMultiple"
                                            placeholder="Enter value" min="0" step="0.1" value="0.5">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="carbsMultiple" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Carbs Multiple</b></label>
                                        <input type="number" class="form-control rounded-pill" id="carbsMultiple"
                                            placeholder="Enter value" min="0" step="0.1" value="1.0">
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <button type="button" onclick="calculateNutrients()"
                                        class="btn rounded-pill text-white" style="background-color: #14153c;">Calculate
                                        Nutrients</button>
                                </div>

                                <!-- Calculated Nutrients -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Required Nutrient Values</b>
                                </h3>
                                <br>
                                <table class="table table-bordered text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nutrient</th>
                                            <th>Grams (g)</th>
                                            <th>Calories (kcal)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Protein</td>
                                            <td><span id="calculatedProteinGrams">0</span></td>
                                            <td><span id="calculatedProteinCalories">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>Fat</td>
                                            <td><span id="calculatedFatGrams">0</span></td>
                                            <td><span id="calculatedFatCalories">0</span></td>
                                        </tr>
                                        <tr>
                                            <td>Carbs</td>
                                            <td><span id="calculatedCarbsGrams">0</span></td>
                                            <td><span id="calculatedCarbsCalories">0</span></td>
                                        </tr>
                                        <tr>
                                            <th colspan="2">Total Calories</th>
                                            <td><span id="calculatedTotalCalories">0</span> / <span
                                                    id="traineeDailyCalorieRecommendation">0</span>
                                                <span id="calorieStatusText"></span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Macronutrient Ratio -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Macronutrient Ratio</b></h3>
                                <br>
                                <p class="fs-4">
                                    Protein: <span id="proteinRatio">0</span>% &nbsp;
                                    Fat: <span id="fatRatio">0</span>% &nbsp;
                                    Carbs: <span id="carbsRatio">0</span>%
                                </p>

                                <div class="progress mb-3" style="height: 30px;">
                                    <div id="proteinProgress" class="progress-bar bg-success" role="progressbar"
                                        style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                    <div id="fatProgress" class="progress-bar bg-warning" role="progressbar"
                                        style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                    <div id="carbsProgress" class="progress-bar bg-info" role="progressbar"
                                        style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>


                                <!-- Food Item Selection -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Food Item Selection</b></h3>
                                <br>

                                <div class="row">
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="foodSelect" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Select Food</b></label>
                                        <select id="foodSelect" class="form-control rounded-pill"></select>
                                    </div>

                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="foodQuantity" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Quantity</b></label>
                                        <div class="d-flex">
                                            <input type="number" id="foodQuantity"
                                                class="form-control w-50 rounded-pill me-2" placeholder="Enter Quantity"
                                                min="1" value="1">
                                            <button type="button" onclick="addFoodToDiet()"
                                                class="btn w-50 rounded-pill text-white"
                                                style="background-color: #14153c;">Add</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nutrition Plan Table -->
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Nutrition Plan</b></h3>
                                <div class="table-responsive">
                                    <table id="foodTable" class="table table-bordered text-center">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Food ID</th>
                                                <th>Food Name</th>
                                                <th>Quantity</th>
                                                <th>Protein (g)</th>
                                                <th>Fat (g)</th>
                                                <th>Carbs (g)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dietTable"></tbody>
                                    </table>
                                </div>

                                <!-- Tracking Totals -->
                                <div class="row my-4">
                                    <div class="col-12">
                                        <h4 style="color:#3c3c3c;"><b>Selected Food Nutrient Totals</b></h4>
                                        <div class="row justify-content-around">
                                            <div class="col-md-3">
                                                <p>Protein: <span id="selectedProteinGrams">0</span>g / <span
                                                        id="targetProteinGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedProteinProgress" class="progress-bar"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Fat: <span id="selectedFatGrams">0</span>g / <span
                                                        id="targetFatGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedFatProgress" class="progress-bar "
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Carbs: <span id="selectedCarbsGrams">0</span>g / <span
                                                        id="targetCarbsGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedCarbsProgress" class="progress-bar"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-3">
                                                <p>Calories: <span id="selectedTotalCalories">0</span> / <span
                                                        id="targetTotalCalories">0</span></p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedCaloriesProgress" class="progress-bar"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Suggest Additional Supplements</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="supplement-form">
                                            <div id="supplement-form-1" class="supplement-form row mb-4">
                                                <!-- Supplement Selection -->
                                                <div class="col-md-4 mb-3">
                                                    <label for="supplementSelect" class="form-label"><b>Select
                                                            Supplement</b></label>
                                                    <select id="supplementSelect" class="form-control rounded-pill"
                                                        required>
                                                        <option value="">Select Supplement</option>
                                                        <!-- Options will be loaded via AJAX -->
                                                    </select>
                                                </div>

                                                <!-- Quantity Selection -->
                                                <div class="col-md-2 mb-3">
                                                    <label for="quantitySelect"
                                                        class="form-label"><b>Quantity</b></label>
                                                    <input type="text" id="quantitySelect"
                                                        class="form-control rounded-pill" min="1" value="1" required>
                                                </div>

                                                <!-- Power Selection -->
                                                <div class="col-md-2 mb-3">
                                                    <label for="powerSelect" class="form-label"><b>Power</b></label>
                                                    <input type="text" id="powerSelect"
                                                        class="form-control rounded-pill" disabled>
                                                </div>

                                                <!-- Brand Selection (read-only field) -->
                                                <div class="col-md-2 mb-3">
                                                    <label for="brandSelect" class="form-label"><b>Brand</b></label>
                                                    <input type="text" id="brandSelect"
                                                        class="form-control rounded-pill">
                                                </div>

                                                <!-- Type Selection (read-only field) -->
                                                <div class="col-md-2 mb-3">
                                                    <label for="typeSelect" class="form-label"><b>Type</b></label>
                                                    <input type="text" id="typeSelect"
                                                        class="form-control rounded-pill">
                                                </div>

                                                <!-- Dosage Selection  -->
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label"><b>Timings</b></label>
                                                    <div class="dosage-options d-flex col-md-12 flex-wrap">
                                                        <div class="col-md-4">
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-before-breakfast-1"
                                                                    value="Before Breakfast" name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-before-breakfast-1">Before
                                                                    Breakfast</label>
                                                            </div>
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-after-breakfast-1"
                                                                    value="After Breakfast" name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-after-breakfast-1">After
                                                                    Breakfast</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-before-lunch-1" value="Before Lunch"
                                                                    name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-before-lunch-1">Before Lunch</label>
                                                            </div>
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-after-lunch-1" value="After Lunch"
                                                                    name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-after-lunch-1">After Lunch</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-before-dinner-1" value="Before Dinner"
                                                                    name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-before-dinner-1">Before Dinner</label>
                                                            </div>
                                                            <div class="form-check mx-1">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="dosage-after-dinner-1" value="After Dinner"
                                                                    name="dosage-1[]">
                                                                <label class="form-check-label"
                                                                    for="dosage-after-dinner-1">After Dinner</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Add Button -->
                                                <div class="col-md-12 mb-3" style="text-align: center;">
                                                    <button type="button" id="addSupplementBtn"
                                                        class="btn rounded-pill text-white w-50"
                                                        style="background-color: #14153c;">
                                                        <i class="mdi mdi-plus"></i> Add Supplement
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Supplements Table -->
                                        <h4 class="mt-4">Selected Supplements</h4>
                                        <div class="table-responsive">
                                            <table id="supplementDataTable" class="table table-bordered text-center">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Supplement Name</th>
                                                        <th>Qty</th>
                                                        <th>Power</th>
                                                        <th>Brand</th>
                                                        <th>Timings</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="supplementTable"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Save Nutrition Plan Button -->
                            <div style="text-align:center" class="form-inputs mt-3">
                                <button type="button" id="updateButton" onclick="updateDietPlan()"
                                    class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">Update Nutrition
                                    Plan</button>
                            </div>

                        </form>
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
        let isFormDirty = false;

        const form = document.getElementById("calculation-2");
        form.addEventListener("input", () => {
            isFormDirty = true;
        });

        form.addEventListener("submit", () => {
            isFormDirty = false; // Form was saved
        });

        // Handle browser/tab close
        window.addEventListener("beforeunload", function (e) {
            if (isFormDirty) {
                e.preventDefault();
                e.returnValue = "You might lose unsaved updates if you switch. Are you sure you want to switch pages?";
                return e.returnValue;
            }
        });

        // Handle internal link clicks
        document.querySelectorAll("a").forEach(anchor => {
            anchor.addEventListener("click", function (e) {
                if (isFormDirty) {
                    const confirmLeave = confirm("You might lose unsaved updates if you switch. Are you sure you want to switch pages?");
                    if (!confirmLeave) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
    <script>
        // Global variables to store data
        let foodItems = [];
        let selectedFoods = [];
        let traineeData = null;
        let calculatedNutrients = {
            proteinGrams: 0,
            fatGrams: 0,
            carbsGrams: 0,
            proteinCalories: 0,
            fatCalories: 0,
            carbsCalories: 0,
            totalCalories: 0
        };

        // Fetch trainee details from the server
        function fetchTraineeDetails() {
            let traineeID = $("#traineeID").val();
            let planID = $("#planID").val();

            if (!traineeID) {
                alert("Please enter a Trainee ID");
                return;
            }

            // Fetch trainee basic details
            $.get("fetch-trainee-2.php?traineeID=" + traineeID, function (data) {
                try {
                    traineeData = JSON.parse(data);
                    if (traineeData.error) {
                        alert(traineeData.error);
                    } else {
                        $("#traineeName").text(traineeData.traineeName);
                        $("#traineeRequirement").text(traineeData.traineeRequirement);
                        $("#traineeCurrentWeight").text(traineeData.traineeCurrentWeight || "0");
                        $("#traineeIdealWeight").text(traineeData.traineeIdealWeight || "0");
                        $("#traineeDailyCalorieRecommendation").text(traineeData.traineeDailyCalorieRecommendation);


                        // After getting trainee details, fetch Nutrition Plan data
                        if (planID) {
                            fetchDietPlanData(planID);
                            fetchSupplementsData(planID);
                        }
                    }
                } catch (e) {
                    console.error("Failed to parse trainee data:", e);
                    alert("Error fetching trainee data");
                }
            });
        }

        // Calculate nutrients based on multiple values
        function calculateNutrients() {
            if (!traineeData || !traineeData.traineeIdealWeight) {
                console.log("Trainee data not available");
                return;
            }

            const idealWeight = parseFloat(traineeData.traineeIdealWeight);
            const proteinMultiple = parseFloat($("#proteinMultiple").val()) || 0;
            const fatMultiple = parseFloat($("#fatMultiple").val()) || 0;
            const carbsMultiple = parseFloat($("#carbsMultiple").val()) || 0;

            // Calculate grams of nutrients
            calculatedNutrients.proteinGrams = Math.round(idealWeight * proteinMultiple);
            calculatedNutrients.fatGrams = Math.round(idealWeight * fatMultiple);
            calculatedNutrients.carbsGrams = Math.round(idealWeight * carbsMultiple);

            // Calculate calories from nutrients
            calculatedNutrients.proteinCalories = calculatedNutrients.proteinGrams * 4;
            calculatedNutrients.fatCalories = calculatedNutrients.fatGrams * 9;
            calculatedNutrients.carbsCalories = calculatedNutrients.carbsGrams * 4;
            calculatedNutrients.totalCalories = calculatedNutrients.proteinCalories + calculatedNutrients.fatCalories + calculatedNutrients.carbsCalories;

            // Update the UI with calculated values
            $("#calculatedProteinGrams").text(calculatedNutrients.proteinGrams);
            $("#calculatedFatGrams").text(calculatedNutrients.fatGrams);
            $("#calculatedCarbsGrams").text(calculatedNutrients.carbsGrams);

            $("#calculatedProteinCalories").text(calculatedNutrients.proteinCalories);
            $("#calculatedFatCalories").text(calculatedNutrients.fatCalories);
            $("#calculatedCarbsCalories").text(calculatedNutrients.carbsCalories);
            $("#calculatedTotalCalories").text(calculatedNutrients.totalCalories);

            // Calculate and display macronutrient ratios
            calculateMacroRatios();

            // Update target values for comparison with selected foods
            $("#targetProteinGrams").text(calculatedNutrients.proteinGrams);
            $("#targetFatGrams").text(calculatedNutrients.fatGrams);
            $("#targetCarbsGrams").text(calculatedNutrients.carbsGrams);
            $("#targetTotalCalories").text(calculatedNutrients.totalCalories);

            // Get recommendation value
            const recommendedCalories = parseFloat($("#traineeDailyCalorieRecommendation").text()) || 0;
            const calculatedCalories = calculatedNutrients.totalCalories;

            // Update calculated calories
            $("#calculatedTotalCalories").text(calculatedCalories);

            // Color and status logic
            const $calorieStatusText = $("#calorieStatusText");
            const $calculatedCaloriesElem = $("#calculatedTotalCalories");

            if (calculatedCalories === recommendedCalories) {
                $calculatedCaloriesElem.css("color", "green");
                $calorieStatusText.text("");
            } else if (calculatedCalories < recommendedCalories) {
                $calculatedCaloriesElem.css("color", "orange");
                $calorieStatusText.html(`<span style="color: orange;">(Deficit)</span>`);
            } else {
                $calculatedCaloriesElem.css("color", "red");
                $calorieStatusText.html(`<span style="color: red;">(Surplus)</span>`);
            }

            // Update diet table to reflect new targets
            updateDietTable();
        }

        // Calculate and display macronutrient ratios
        function calculateMacroRatios() {
            if (calculatedNutrients.totalCalories <= 0) return;

            const proteinRatio = Math.round((calculatedNutrients.proteinCalories / calculatedNutrients.totalCalories) * 100);
            const fatRatio = Math.round((calculatedNutrients.fatCalories / calculatedNutrients.totalCalories) * 100);
            const carbsRatio = Math.round((calculatedNutrients.carbsCalories / calculatedNutrients.totalCalories) * 100);

            // Update ratio text
            $("#proteinRatio").text(proteinRatio);
            $("#fatRatio").text(fatRatio);
            $("#carbsRatio").text(carbsRatio);

            // Update progress bars
            $("#proteinProgress").css("width", proteinRatio + "%").attr("aria-valuenow", proteinRatio);
            $("#fatProgress").css("width", fatRatio + "%").attr("aria-valuenow", fatRatio);
            $("#carbsProgress").css("width", carbsRatio + "%").attr("aria-valuenow", carbsRatio);
        }

        // Fetch food items from the server
        function fetchFoodItems() {
            $.get("fetch-food-items.php", function (data) {
                try {
                    // Parse the response if it's a string
                    if (typeof data === 'string') {
                        foodItems = JSON.parse(data);
                    } else {
                        foodItems = data;
                    }

                    // Ensure all numeric values are properly converted
                    foodItems = foodItems.map(food => ({
                        ...food,
                        foodProtein: parseFloat(food.foodProtein) || 0,
                        foodFat: parseFloat(food.foodFat) || 0,
                        foodCarbs: parseFloat(food.foodCarbs) || 0,
                        foodQuantity: parseFloat(food.foodQuantity) || 1
                    }));

                    let options = "<option value=''>Select Food</option>";
                    foodItems.forEach((food) => {
                        options += `<option value="${food.foodItemID}" 
                            data-protein="${food.foodProtein}" 
                            data-fat="${food.foodFat}" 
                            data-carbs="${food.foodCarbs}" 
                            data-quantity="${food.foodQuantity}">${food.foodName}</option>`;
                    });
                    $("#foodSelect").html(options);
                } catch (e) {
                    console.error("Error processing food items:", e);
                    console.log("Raw data received:", data);
                }
            }).fail(function (xhr, status, error) {
                console.error("Error fetching food items:", error);
                console.log("Response:", xhr.responseText);
            });
        }

        // Handle food selection change
        function handleFoodSelection() {
            let foodItemID = $("#foodSelect").val();

            if (!foodItemID) {
                $("#foodQuantity").val(1);
                return;
            }

            // Get selected food's default quantity
            const selectedOption = $("#foodSelect option:selected");
            const defaultQuantity = selectedOption.data("quantity") || 1;
            $("#foodQuantity").val(defaultQuantity);
        }

        // Add selected food to Nutrition Plan
        function addFoodToDiet() {
            let foodItemID = $("#foodSelect").val();
            let quantity = parseInt($("#foodQuantity").val());

            if (!foodItemID || isNaN(quantity) || quantity < 1) {
                alert("Please select a food item and enter a valid quantity");
                return;
            }

            // Find the selected food item
            let food = foodItems.find((f) => f.foodItemID == foodItemID);
            if (!food) return;

            // Calculate the nutrients based on quantity ratio
            const defaultQuantity = parseFloat(food.foodQuantity) || 1;
            const ratio = quantity / defaultQuantity;

            // Add to selected foods with scaled nutrients
            selectedFoods.push({
                ...food,
                quantity: quantity,
                proteinGrams: (food.foodProtein * ratio).toFixed(1),
                fatGrams: (food.foodFat * ratio).toFixed(1),
                carbsGrams: (food.foodCarbs * ratio).toFixed(1),
                proteinCalories: food.foodProtein * ratio * 4,
                fatCalories: food.foodFat * ratio * 9,
                carbsCalories: food.foodCarbs * ratio * 4
            });

            // Update the diet table
            updateDietTable();

            // Reset selection
            $("#foodSelect").val("");
            $("#foodQuantity").val(1);
        }

        // Remove food from Nutrition Plan
        function removeFoodFromDiet(index) {
            selectedFoods.splice(index, 1);
            updateDietTable();
        }

        // Update the diet table with selected foods
        function updateDietTable() {
            let tableHTML = "";
            let totalProteinGrams = 0,
                totalFatGrams = 0,
                totalCarbsGrams = 0,
                totalCalories = 0;

            selectedFoods.forEach((food, index) => {
                const proteinGrams = parseFloat(food.proteinGrams);
                const fatGrams = parseFloat(food.fatGrams);
                const carbsGrams = parseFloat(food.carbsGrams);

                tableHTML += `<tr>
                    <td>${food.foodItemID}</td>
                    <td><a href="${food.foodLink}" target='_blank'>${food.foodName}</a></td>
                    <td>${food.quantity}</td>
                    <td>${proteinGrams.toFixed(1)}</td>
                    <td>${fatGrams.toFixed(1)}</td>
                    <td>${carbsGrams.toFixed(1)}</td>                    
                    <td><button type="button" class="btn w-100 rounded-pill text-white" 
                        style="background-color: #14153c;" 
                        onclick="removeFoodFromDiet(${index})">Remove</button></td>
                </tr>`;

                // Add to totals
                totalProteinGrams += proteinGrams;
                totalFatGrams += fatGrams;
                totalCarbsGrams += carbsGrams;
                totalCalories += food.proteinCalories + food.fatCalories + food.carbsCalories;
            });

            // Update the diet table
            $("#dietTable").html(tableHTML);

            // Update tracking totals
            $("#selectedProteinGrams").text(totalProteinGrams.toFixed(1));
            $("#selectedFatGrams").text(totalFatGrams.toFixed(1));
            $("#selectedCarbsGrams").text(totalCarbsGrams.toFixed(1));
            $("#selectedTotalCalories").text(Math.round(totalCalories));

            // Update progress bars for tracking
            updateTrackingProgressBars(
                totalProteinGrams, calculatedNutrients.proteinGrams,
                totalFatGrams, calculatedNutrients.fatGrams,
                totalCarbsGrams, calculatedNutrients.carbsGrams,
                totalCalories, calculatedNutrients.totalCalories
            );
        }

        function updateNutrientProgressBar(current, target, barId) {
            const percent = (current / target) * 100;
            const progressBar = document.getElementById(barId);

            progressBar.style.width = Math.min(percent, 100) + "%"; // Limit width to 100% visually
            progressBar.setAttribute("aria-valuenow", percent.toFixed(1));

            // Remove previous color classes
            progressBar.classList.remove("bg-success", "bg-warning", "bg-info", "bg-primary", "bg-danger");

            if (percent < 100) {
                // Normal color (based on nutrient)
                if (barId.includes("Protein")) progressBar.classList.add("bg-success");
                else if (barId.includes("Fat")) progressBar.classList.add("bg-warning");
                else if (barId.includes("Carbs")) progressBar.classList.add("bg-info");
                else progressBar.classList.add("bg-primary"); // Calories
            } else if (percent === 100) {
                progressBar.classList.add("bg-success"); // Full = green
            } else {
                progressBar.classList.add("bg-danger"); // Overfilled = red
            }
        }


        function updateTrackingProgressBars(proteinGrams, targetProteinGrams, fatGrams, targetFatGrams,
            carbsGrams, targetCarbsGrams, totalCalories, targetTotalCalories) {

            function updateBar(current, target, selector, defaultClass) {
                const percent = (current / target * 100) || 0;
                const cappedPercent = Math.min(percent, 100);
                const bar = $(selector);

                // Remove all Bootstrap color classes
                bar.removeClass("bg-success bg-warning bg-info bg-primary bg-danger");

                let colorClass;

                if (percent > 100) {
                    colorClass = "bg-danger"; // Overfilled = Red
                } else if (Math.abs(percent - 100) < 1) {
                    colorClass = "bg-success"; // Exactly 100% = Green
                } else {
                    colorClass = defaultClass; // Default color while filling
                }

                // Apply color and progress
                bar.addClass(colorClass)
                    .css("width", cappedPercent + "%")
                    .attr("aria-valuenow", percent.toFixed(1));
            }


            // Call updateBar for each nutrient
            updateBar(proteinGrams, targetProteinGrams, "#selectedProteinProgress", "bg-success");
            updateBar(fatGrams, targetFatGrams, "#selectedFatProgress", "bg-warning");
            updateBar(carbsGrams, targetCarbsGrams, "#selectedCarbsProgress", "bg-info");
            updateBar(totalCalories, targetTotalCalories, "#selectedCaloriesProgress", "bg-primary");
        }



        // Update the Nutrition Plan
        function updateDietPlan() {
            let traineeID = $("#traineeID").val();
            let planID = $("#planID").val();

            if (!traineeID) {
                alert("Please fetch trainee details first");
                return;
            }

            if (calculatedNutrients.totalCalories <= 0) {
                alert("Please calculate nutrient values first");
                return;
            }

            if (selectedFoods.length === 0) {
                alert("Please add at least one food item to the Nutrition Plan");
                return;
            }

            // Prepare data for submission
            const dietPlanData = {
                planID: planID,
                traineeID: traineeID,
                foods: selectedFoods.map(food => ({
                    foodItemID: food.foodItemID,
                    foodName: food.foodName,
                    quantity: food.quantity,
                    proteinGrams: food.proteinGrams,
                    fatGrams: food.fatGrams,
                    carbsGrams: food.carbsGrams,
                    proteinCalories: food.proteinCalories,
                    fatCalories: food.fatCalories,
                    carbsCalories: food.carbsCalories
                })),
                nutrition: {
                    totalCalories: calculatedNutrients.totalCalories,
                    proteinGrams: calculatedNutrients.proteinGrams,
                    fatGrams: calculatedNutrients.fatGrams,
                    carbsGrams: calculatedNutrients.carbsGrams,
                    proteinCalories: calculatedNutrients.proteinCalories,
                    fatCalories: calculatedNutrients.fatCalories,
                    carbsCalories: calculatedNutrients.carbsCalories,
                    proteinMultiple: parseFloat($("#proteinMultiple").val()),
                    fatMultiple: parseFloat($("#fatMultiple").val()),
                    carbsMultiple: parseFloat($("#carbsMultiple").val())
                },
                supplements: window.selectedSupplements || []
            };

            // Show updating spinner or message
            $("#updateButton").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...');
            $("#updateButton").prop('disabled', true);

            // Send to server
            $.ajax({
                url: "update-diet-plan-2.php",
                type: "POST",
                data: JSON.stringify(dietPlanData),
                contentType: "application/json",
                dataType: "json",
                success: function (result) {
                    if (result.success) {
                        alert("Nutrition Plan and supplements updated successfully!");
                        window.location = "./view-reports.php";
                    } else {
                        alert("Error: " + (result.message || "Failed to update Nutrition Plan"));
                    }

                    // Reset button state
                    $("#updateButton").html('Update Nutrition Plan');
                    $("#updateButton").prop('disabled', false);
                },
                error: function (xhr, status, error) {
                    console.error("Server response:", xhr.responseText);
                    alert("Error: Failed to communicate with server");
                    // Reset button state
                    $("#updateButton").html('Update Nutrition Plan');
                    $("#updateButton").prop('disabled', false);
                }
            });
        }

        // Function to preview nutrients based on selected food and quantity
        function updateNutrientPreview() {
            // This function can be implemented if you want to show nutrient preview
            // before adding the food item to the Nutrition Plan
            let foodItemID = $("#foodSelect").val();
            let quantity = parseInt($("#foodQuantity").val());

            if (!foodItemID || isNaN(quantity) || quantity < 1) {
                return;
            }

            // Find the selected food item
            let food = foodItems.find((f) => f.foodItemID == foodItemID);
            if (!food) return;

            // Could add preview calculations here if needed
            // For now we'll leave it empty as the preview is handled when adding food
        }

        // Function to fetch Nutrition Plan data
        function fetchDietPlanData(planID) {
            $.ajax({
                url: 'fetch-diet-plan-data.php',
                type: 'GET',
                data: { planID: planID },
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        // Set traineeData globally
                        traineeData = {
                            traineeName: data.traineeName,
                            traineeRequirement: data.planRequirement,
                            traineeCurrentWeight: data.currentWeight,
                            traineeIdealWeight: data.idealWeight
                        };

                        // Set nutrient multiple values
                        $("#proteinMultiple").val(data.proteinMultiple);
                        $("#fatMultiple").val(data.fatMultiple);
                        $("#carbsMultiple").val(data.carbsMultiple);

                        // Set trainee details
                        $("#traineeName").text(data.traineeName);
                        $("#traineeRequirement").text(data.planRequirement);
                        $("#traineeCurrentWeight").text(data.currentWeight);
                        $("#traineeIdealWeight").text(data.idealWeight);

                        // Calculate and display nutrients
                        calculateNutrients();

                        // Clear existing foods
                        selectedFoods = [];

                        // Add each food item from the response
                        if (data.foodItems && Array.isArray(data.foodItems)) {
                            data.foodItems.forEach(function (food) {
                                selectedFoods.push({
                                    foodItemID: food.foodItemID,
                                    foodName: food.foodName,
                                    foodLink: food.foodLink,
                                    quantity: food.quantity,
                                    proteinGrams: food.proteinGrams,
                                    fatGrams: food.fatGrams,
                                    carbsGrams: food.carbsGrams,
                                    proteinCalories: food.proteinCalories,
                                    fatCalories: food.fatCalories,
                                    carbsCalories: food.carbsCalories
                                });
                            });

                            // Update the diet table
                            updateDietTable();
                        }
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching Nutrition Plan data:', error);
                    console.log('Response:', xhr.responseText);
                }
            });
        }

        // Function to fetch supplements data
        function fetchSupplementsData(planID) {
            $.ajax({
                url: 'fetch-supplements-data.php',
                type: 'GET',
                data: { planID: planID },
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        // Clear existing supplements
                        window.selectedSupplements = [];

                        // Parse supplement data
                        const supplementIds = JSON.parse(data.supplement_ids);
                        const supplementNames = JSON.parse(data.supplement_names);
                        const types = JSON.parse(data.type);
                        const quantities = JSON.parse(data.quantities);
                        const powers = JSON.parse(data.powers);
                        const brands = JSON.parse(data.brands);
                        const dosages = JSON.parse(data.dosages);
                        const links = JSON.parse(data.links);
                        const compositions = JSON.parse(data.compositions);

                        // Add each supplement
                        for (let i = 0; i < supplementIds.length; i++) {
                            window.selectedSupplements.push({
                                supplement_id: supplementIds[i],
                                supplement_name: supplementNames[i],
                                type: types[i],
                                quantity: quantities[i],
                                power: powers[i],
                                brand: brands[i],
                                dosage: dosages[i],
                                link: links[i],
                                composition: compositions[i]
                            });
                        }

                        // Update supplements table
                        updateSupplementsTable();
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching supplements data:', error);
                }
            });
        }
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

    <!-- Suppliment Script -->
    <script>
        $(document).ready(function () {
            // Fetch food items
            fetchFoodItems();

            // Set up event listeners
            $("#foodSelect").on("change", handleFoodSelection);
            $("#foodQuantity").on("input", updateNutrientPreview);

            // Initialize supplements functionality
            initializeSupplements();
        });

        // Function to initialize supplements functionality
        function initializeSupplements() {
            // Initialize array to store supplements
            window.selectedSupplements = [];

            // Load supplements from the database
            loadSupplements();

            // Add change event for supplement selection
            $("#supplementSelect").on("change", function () {
                const supplementId = $(this).val();
                if (supplementId) {
                    fetchSupplementDetails(supplementId);
                } else {
                    clearSupplementFields();
                }
            });

            // Handle quantity change to update power field
            $('#quantitySelect').on('change', function () {
                updatePowerField();
            });

            // Add supplement button click handler
            $('#addSupplementBtn').on('click', function () {
                addSupplement();
            });

            // Initialize form structure
            initializeFormStructure();
        }

        // Function to load supplements from the database
        function loadSupplements() {
            $.ajax({
                url: 'fetch-supplements.php',
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    window.supplementsData = data;
                    populateDropdown($('#supplementSelect'), data);
                },
                error: function (xhr, status, error) {
                    console.error('Error loading supplements:', error);
                }
            });
        }

        // Function to populate a dropdown with supplement options
        function populateDropdown(dropdown, data) {
            dropdown.empty();
            dropdown.append('<option value="">Select Supplement</option>');
            $.each(data, function (index, supplement) {
                dropdown.append('<option value="' + supplement.id + '">' +
                    supplement.supplementName + '</option>');
            });
        }

        // Function to fetch supplement details
        function fetchSupplementDetails(supplementId) {
            $.ajax({
                url: 'fetch-supplement-data.php',
                type: 'GET',
                data: { id: supplementId },
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        const supplementSelect = $('#supplementSelect');
                        supplementSelect.data('link', data.link || '');
                        supplementSelect.data('composition', data.composition || '');

                        if (data.power) {
                            const match = data.power.match(/(\d+(\.\d+)?)/);
                            if (match) {
                                const basePowerVal = parseFloat(match[1]);
                                const quantity = parseInt(data.quantity) || 1;
                                supplementSelect.data('base-power', basePowerVal / quantity);
                            }
                        }

                        setSupplementFormValues({
                            quantity: data.quantity || 1,
                            power: data.power || '',
                            brand: data.brand || '',
                            type: data.type || ''
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching supplement details:', error);
                }
            });
        }

        // Function to set supplement form values
        function setSupplementFormValues(data) {
            $('#quantitySelect').val(data.quantity || '');
            $('#powerSelect').val(data.power || '');
            $('#brandSelect').val(data.brand || '');
            $('#typeSelect').val(data.type || '');
            updatePowerField();
        }

        // Function to clear supplement fields
        function clearSupplementFields() {
            $('#quantitySelect').val(1);
            $('#powerSelect').val('');
            $('#brandSelect').val('');
            $('#typeSelect').val('');
        }

        // Function to update power field
        function updatePowerField() {
            const supplementSelect = $('#supplementSelect');
            const quantitySelect = $('#quantitySelect');
            const powerSelect = $('#powerSelect');

            const supplementId = supplementSelect.val();
            const quantity = parseInt(quantitySelect.val()) || 1;

            if (supplementId) {
                const powerVal = powerSelect.val();
                if (powerVal) {
                    const match = powerVal.match(/(\d+)(\s*.*)?/);
                    if (match) {
                        let basePower;
                        if (supplementSelect.data('base-power')) {
                            basePower = supplementSelect.data('base-power');
                        } else {
                            const currentPower = parseFloat(match[1]);
                            basePower = currentPower / quantity;
                            supplementSelect.data('base-power', basePower);
                        }
                        const unit = match[2] || '';
                        const newPower = Math.round(basePower * quantity) + unit;
                        powerSelect.val(newPower);
                    }
                }
            }
        }

        // Function to add supplement
        function addSupplement() {
            const supplementId = $('#supplementSelect').val();
            if (!supplementId) {
                alert('Please select a supplement first');
                return;
            }

            const supplementName = $('#supplementSelect option:selected').text();
            const quantity = $('#quantitySelect').val();
            const power = $('#powerSelect').val();
            const brand = $('#brandSelect').val();
            const type = $('#typeSelect').val();

            const selectedDosages = [];
            $('input[name="dosage-1[]"]:checked').each(function () {
                selectedDosages.push($(this).val());
            });

            const supplementData = {
                supplement_id: supplementId,
                supplement_name: supplementName,
                quantity: quantity,
                power: power,
                brand: brand,
                type: type,
                dosage: selectedDosages,
                link: $('#supplementSelect').data('link') || '',
                composition: $('#supplementSelect').data('composition') || ''
            };

            window.selectedSupplements.push(supplementData);
            updateSupplementsTable();

            $('#supplementSelect').val('');
            clearSupplementFields();
            $('input[name="dosage-1[]"]').prop('checked', false);
        }

        // Function to update supplements table
        function updateSupplementsTable() {
            const supplementTable = $('#supplementTable');
            supplementTable.empty();

            $.each(window.selectedSupplements, function (index, supplement) {
                const dosageText = supplement.dosage.join(', ');
                const row = $('<tr>');
                row.append($('<td>').text(supplement.supplement_id));
                row.append(
                    $('<td>').append(
                        $('<a>')
                            .attr('href', supplement.link)
                            .attr('target', '_blank')  // Opens link in new tab
                            .text(supplement.supplement_name)
                    )
                );
                row.append($('<td>').text(supplement.quantity));
                row.append($('<td>').text(supplement.power));
                row.append($('<td>').text(supplement.brand));
                row.append($('<td>').text(dosageText));


                const removeBtn = $('<button>')
                    .addClass('btn w-100 rounded-pill text-white')
                    .html('Remove')
                    .css('background-color', '#14153c')
                    .on('click', function () {
                        window.selectedSupplements.splice(index, 1);
                        updateSupplementsTable();
                    });

                row.append($('<td>').append(removeBtn));
                supplementTable.append(row);
            });
        }

        // Function to initialize form structure
        function initializeFormStructure() {
            $('#brandSelect, #typeSelect').prop('readonly', true);
        }
    </script>


</body>

</html>