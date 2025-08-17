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

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add-food-item'])) {
    // Retrieve and sanitize input data
    $foodName = mysqli_real_escape_string($link, $_POST['food-name']);
    $foodQuantity = intval($_POST['food-quantity']);
    $foodProtein = intval($_POST['food-protein']);
    $foodFat = intval($_POST['food-fat']);
    $foodCarbs = intval($_POST['food-carbs']);
    $foodFiber = intval($_POST['food-fiber']);
    $foodCalories = intval($_POST['food-calories']);

    // Insert data into the food_items table
    $sql = "INSERT INTO food_items (foodName, foodQuantity, foodProtein, foodFat, foodCarbs, foodFiber, foodCalories) 
            VALUES ('$foodName', '$foodQuantity', '$foodProtein', '$foodFat', '$foodCarbs', '$foodFiber', '$foodCalories')";

    if (mysqli_query($link, $sql)) {
        echo '<script>alert("Food item added successfully!"); window.location.href="./view-all-food-items.php";</script>';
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
                                <h2 class="my-4 text-center text-black">Calculation Method 1</h2>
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
                            method=' POST' id="calculation-1">

                            <!-- Trainee ID -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="traineeID" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Enter Trainee ID</b></label>
                                <div class="d-flex">
                                    <input type="number" class="form-control w-75 rounded-pill me-2" id="traineeID"
                                        value="<?php echo $traineeID; ?>" placeholder="Enter Trainee ID" required>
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

                                <p class="fs-4">Name: <span id="traineeName"></span></p>
                                <!-- <p class="fs-4">Height: <span id="traineeHeight">0</span> cm</p>
                                <p class="fs-4">Gender: <span id="traineeGender"></span></p>
                                <p class="fs-4">Current Weight: <span id="traineeWeight">0</span> kg</p>
                                <p class="fs-4">Plan Requirement: <span id="traineePlanRequirement"></span></p> -->
                                <p class="fs-4" style="display: none;">Ideal Weight: <span
                                        id="traineeIdealWeight">0</span> kg</p>


                                <!-- ADDED: Trainee Plan Requirement Section -->
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Trainee Plan Calculation</b>
                                </h3>
                                <div class="row">

                                    <!-- Trainee Calorie Recommendation -->
                                    <!-- <div class="col-md-8 mb-3 form-inputs">
                                        <label for="trainee-calorie-recommendation" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Calorie
                                                Recommendation</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-calorie-recommendation" name="trainee-calorie-recommendation"
                                            placeholder="Enter Calorie Recommendation" disabled>
                                    </div> -->

                                    <table class="table table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nutrient</th>
                                                <th>Intake (%)</th>
                                                <th>Kcal</th>
                                                <th>Quantity (g)</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Protein</td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-daily-protein-intake"
                                                        name="trainee-daily-protein-intake"
                                                        placeholder="Enter Daily Protein Intake">
                                                </td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-protein-quantity" name="trainee-protein-quantity"
                                                        placeholder="Enter Protein Quantity" readonly></td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-protein-calories" name="trainee-protein-calories"
                                                        placeholder="Enter Protein Calories" readonly></td>

                                            </tr>
                                            <tr>
                                                <td>Fat</td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-daily-fat-intake" name="trainee-daily-fat-intake"
                                                        placeholder="Enter Daily Fat Intake"></td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-fat-quantity" name="trainee-fat-quantity"
                                                        placeholder="Enter Fat Quantity" readonly></td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-fat-calories" name="trainee-fat-calories"
                                                        placeholder="Enter Fat Calories" readonly></td>

                                            </tr>
                                            <tr>
                                                <td>Carbs</td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-daily-carbs-intake"
                                                        name="trainee-daily-carbs-intake"
                                                        placeholder="Enter Daily Carbs Intake"></td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-carbs-quantity" name="trainee-carbs-quantity"
                                                        placeholder="Enter Carbs Quantity" readonly></td>
                                                <td><input type="number" class="form-control rounded-pill"
                                                        id="trainee-carbs-calories" name="trainee-carbs-calories"
                                                        placeholder="Enter Carbs Calories" readonly></td>

                                            </tr>
                                            <tr>
                                                <th colspan="3">Total Calories</th>
                                                <td><span id="calculatedTotalCalories">0</span> / <span
                                                        id="trainee-calorie-recommendation">0</span> <span
                                                        id="calculatedStatus">Status</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>




                                <!-- Calculated Nutrients -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Nutrients based on diet
                                        selection</b></h3>
                                <br>

                                <!-- <p class="fs-4">Calories: <span class="targetTotalCalories">0</span> kcal <span></span>
                                </p> -->
                                <!-- <div class="progress mb-3" style="height: 20px;">
                                    <div id="calorieProgress" class="progress-bar" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div> -->

                                <p class="fs-4">Macros (g):
                                    Protein: <span class="proteinRatio">0</span> |
                                    Fat: <span class="fatRatio">0</span> |
                                    Carbs: <span class="carbsRatio">0</span>
                                </p>

                                <!-- Combined Stacked Macronutrient Bar -->
                                <div class="progress mb-3" style="height: 25px;">
                                    <div id="proteinProgress" class="progress-bar bg-success" role="progressbar"
                                        style="width: 0%" title="Protein"></div>
                                    <div id="fatProgress" class="progress-bar bg-warning" role="progressbar"
                                        style="width: 0%" title="Fat"></div>
                                    <div id="carbsProgress" class="progress-bar bg-info" role="progressbar"
                                        style="width: 0%" title="Carbs"></div>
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
                                                        class="targetProteinGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedProteinProgress" class="progress-bar bg-success"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Fat: <span id="selectedFatGrams">0</span>g / <span
                                                        class="targetFatGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedFatProgress" class="progress-bar bg-warning"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Carbs: <span id="selectedCarbsGrams">0</span>g / <span
                                                        class="targetCarbsGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedCarbsProgress" class="progress-bar bg-info"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-3">
                                                <p>Calories: <span id="selectedTotalCalories">0</span> / <span
                                                        class="targetTotalCalories">0</span></p>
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
                                <button type="button" id="saveButton" onclick="updateDietPlan()"
                                    class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">
                                    Update Nutrition Plan
                                </button>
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

        const form = document.getElementById("calculation-1");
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
        // Function to calculate and update total calories
        function getCaloriesFromInput(id) {
            const element = document.getElementById(id);
            return element ? parseFloat(element.value) || 0 : 0;
        }

        function getCaloriesFromText(id) {
            const element = document.getElementById(id);
            return element ? parseFloat(element.textContent) || 0 : 0;
        }

        function updateTotalCalories() {
            const proteinCalories = getCaloriesFromInput('trainee-protein-calories');
            const fatCalories = getCaloriesFromInput('trainee-fat-calories');
            const carbsCalories = getCaloriesFromInput('trainee-carbs-calories');
            const recommendedCalories = getCaloriesFromText('trainee-calorie-recommendation');

            const totalCalories = proteinCalories + fatCalories + carbsCalories;

            const calculatedSpan = document.getElementById('calculatedTotalCalories');
            const calculatedStatus = document.getElementById('calculatedStatus');

            let statusText = '';
            let color = '';

            if (totalCalories > recommendedCalories) {
                statusText = ' (Surplus)';
                color = 'red';
            } else if (totalCalories < recommendedCalories) {
                statusText = ' (Deficit)';
                color = 'orange';
            } else {
                statusText = '';
                color = 'green';
            }

            if (calculatedSpan) {
                calculatedSpan.textContent = totalCalories;
                calculatedSpan.style.color = color;
            }

            if (calculatedStatus) {
                calculatedStatus.textContent = statusText || ' ';
                calculatedStatus.style.color = color;
            }

        }

        function observeCaloriesFields() {
            const fieldIds = [
                'trainee-protein-calories',
                'trainee-fat-calories',
                'trainee-carbs-calories'
            ];

            fieldIds.forEach(id => {
                const input = document.getElementById(id);
                if (!input) return;

                // Update on user input
                input.addEventListener('input', updateTotalCalories);

                // Observe DOM mutations
                const observer = new MutationObserver(updateTotalCalories);
                observer.observe(input, {
                    attributes: true,
                    childList: true,
                    characterData: true,
                    subtree: true
                });

                // Fallback polling
                setInterval(updateTotalCalories, 500);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateTotalCalories();       // Initial calculation
            observeCaloriesFields();     // Setup observers
        });

        // Function to create a stacked macronutrient bar graph for trainee target values
        function createTraineeMacronutrientChart() {
            // Get trainee target macronutrient values
            const targetProtein = parseFloat($("#trainee-protein-quantity").val()) || 0;
            const targetFat = parseFloat($("#trainee-fat-quantity").val()) || 0;
            const targetCarbs = parseFloat($("#trainee-carbs-quantity").val()) || 0;

            // Calculate total grams
            const totalGrams = targetProtein + targetFat + targetCarbs;

            if (totalGrams <= 0) {
                $("#macronutrientStackedBar").html('');
                return;
            }

            // Calculate percentages
            const proteinPercentage = (targetProtein / totalGrams) * 100;
            const fatPercentage = (targetFat / totalGrams) * 100;
            const carbsPercentage = (targetCarbs / totalGrams) * 100;

            // Create stacked bar
            $("#macronutrientStackedBar").html(`
        <div class="progress-bar bg-success" role="progressbar" style="width: ${proteinPercentage}%" 
             aria-valuenow="${proteinPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${proteinPercentage.toFixed(0)}% Protein
        </div>
        <div class="progress-bar bg-warning" role="progressbar" style="width: ${fatPercentage}%" 
             aria-valuenow="${fatPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${fatPercentage.toFixed(0)}% Fat
        </div>
        <div class="progress-bar bg-info" role="progressbar" style="width: ${carbsPercentage}%" 
             aria-valuenow="${carbsPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${carbsPercentage.toFixed(0)}% Carbs
        </div>
    `);
        }

        // Update the fetchTraineeDetails function to call our new chart function
        function updateFetchTraineeDetails() {
            // Find the original fetchTraineeDetails function and modify it
            let originalFunction = fetchTraineeDetails.toString();

            // Find the position right after updateNutrientCalculations() is called
            let insertPosition = originalFunction.indexOf("updateNutrientCalculations()") + "updateNutrientCalculations()".length;

            // Insert our new function call
            let newFunctionText = originalFunction.slice(0, insertPosition) +
                ";\n\n            // Update trainee macronutrient chart\n            createTraineeMacronutrientChart()" +
                originalFunction.slice(insertPosition);

            // Replace the original function
            eval("fetchTraineeDetails = " + newFunctionText);
        }

        // Also update the updateNutrientCalculations function to call our chart function
        function updateNutrientCalculationsFunction() {
            // Find the original updateNutrientCalculations function and modify it
            let originalFunction = updateNutrientCalculations.toString();

            // Find the position at the end of the function before the last closing brace
            let insertPosition = originalFunction.lastIndexOf("}");

            // Insert our new function call
            let newFunctionText = originalFunction.slice(0, insertPosition) +
                "\n            // Update trainee macronutrient chart\n            createTraineeMacronutrientChart();\n        " +
                originalFunction.slice(insertPosition);

            // Replace the original function
            eval("updateNutrientCalculations = " + newFunctionText);
        }

        // Update the HTML to include a container for the trainee macronutrient distribution
        function addTraineeMacronutrientChart() {
            // Check if we already have a container for the trainee chart
            if ($("#macronutrientStackedBar").length === 0) {
                // Add container after the progress bars
                $(".progress:last").after(
                    '<h4 class="mt-4">Trainee Target Macronutrient Distribution</h4>' +
                    '<div id="macronutrientStackedBar" class="progress mb-3" style="height: 30px;"></div>'
                );
            }
        }
        // Function to update progress bars for selected foods vs targets
        function updateNutrientProgressBars() {
            // Get target values - ensure these are treated as numbers
            const targetProtein = parseFloat($(".targetProteinGrams").text()) || 0;
            const targetFat = parseFloat($(".targetFatGrams").text()) || 0;
            const targetCarbs = parseFloat($(".targetCarbsGrams").text()) || 0;
            const targetCalories = (targetProtein * 4) + (targetFat * 9) + (targetCarbs * 4);

            // Get selected values
            const selectedProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const selectedFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const selectedCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;
            const selectedCalories = (selectedProtein * 4) + (selectedCarbs * 4) + (selectedFat * 9);

            // Calculate percentages
            const proteinPercent = targetProtein > 0 ? (selectedProtein / targetProtein * 100) : 0;
            const fatPercent = targetFat > 0 ? (selectedFat / targetFat * 100) : 0;
            const carbsPercent = targetCarbs > 0 ? (selectedCarbs / targetCarbs * 100) : 0;
            const caloriesPercent = targetCalories > 0 ? (selectedCalories / targetCalories * 100) : 0;

            // Update progress bars with color coding
            updateProgressBarColor("#selectedProteinProgress", proteinPercent);
            updateProgressBarColor("#selectedFatProgress", fatPercent);
            updateProgressBarColor("#selectedCarbsProgress", carbsPercent);
            updateProgressBarColor("#selectedCaloriesProgress", caloriesPercent);

            // Update the width of progress bars
            $("#selectedProteinProgress").css("width", Math.min(proteinPercent, 100) + "%");
            $("#selectedFatProgress").css("width", Math.min(fatPercent, 100) + "%");
            $("#selectedCarbsProgress").css("width", Math.min(carbsPercent, 100) + "%");
            $("#selectedCaloriesProgress").css("width", Math.min(caloriesPercent, 100) + "%");

            // Update the text colors
            updateTextColor("#selectedProteinGrams", proteinPercent);
            updateTextColor("#selectedFatGrams", fatPercent);
            updateTextColor("#selectedCarbsGrams", carbsPercent);
            updateTextColor("#selectedTotalCalories", caloriesPercent);
        }

        // Function to update progress bar color based on percentage
        function updateProgressBarColor(elementId, percent) {
            const element = $(elementId);
            element.removeClass("bg-success bg-warning bg-danger");

            if (percent < 90) {
                element.addClass("bg-warning"); // Yellow for under 90%
            } else if (percent >= 90 && percent <= 110) {
                element.addClass("bg-success"); // Green for 90-110%
            } else {
                element.addClass("bg-danger"); // Red for over 110%
            }
        }

        // Function to update text color based on percentage
        function updateTextColor(elementId, percent) {
            const element = $(elementId);
            element.removeClass("text-success text-warning text-danger");

            if (percent < 90) {
                element.addClass("text-warning"); // Yellow for under 90%
            } else if (percent >= 90 && percent <= 110) {
                element.addClass("text-success"); // Green for 90-110%
            } else {
                element.addClass("text-danger"); // Red for over 110%
            }
        }

        // Update the updateCalorieTotals function to call updateNutrientProgressBars
        function updateCalorieTotals() {
            // Get the current macronutrient values
            const totalProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const totalFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const totalCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;

            // Calculate calories (protein: 4cal/g, fat: 9cal/g, carbs: 4cal/g)
            const proteinCalories = totalProtein * 4;
            const fatCalories = totalFat * 9;
            const carbsCalories = totalCarbs * 4;

            // Sum total calories
            const totalCalories = proteinCalories + fatCalories + carbsCalories;

            // Update the UI
            $("#selectedTotalCalories").text(totalCalories.toFixed(0));
            $("#calculatedCalories").text(totalCalories.toFixed(0));

            // Update progress bars with color coding
            updateNutrientProgressBars();
        }

        // New function to create a stacked macronutrient bar graph
        function createStackedMacronutrientChart() {
            // Check if we have a container for the chart
            if ($("#macronutrientStackedBar").length === 0) {
                // Add container after the individual progress bars
                $(".progress:last").after('<h4 class="mt-4">Combined Macronutrient Distribution</h4><div id="macronutrientStackedBar" class="progress mb-3" style="height: 30px;"></div>');
            }

            // Get macronutrient values
            const totalProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const totalFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const totalCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;

            // Calculate total grams
            const totalGrams = totalProtein + totalFat + totalCarbs;

            if (totalGrams <= 0) {
                $("#macronutrientStackedBar").html('');
                return;
            }

            // Calculate percentages
            const proteinPercentage = (totalProtein / totalGrams) * 100;
            const fatPercentage = (totalFat / totalGrams) * 100;
            const carbsPercentage = (totalCarbs / totalGrams) * 100;

            // Create stacked bar
            $("#macronutrientStackedBar").html(`
        <div class="progress-bar bg-success" role="progressbar" style="width: ${proteinPercentage}%" 
             aria-valuenow="${proteinPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${proteinPercentage.toFixed(0)}% Protein
        </div>
        <div class="progress-bar bg-warning" role="progressbar" style="width: ${fatPercentage}%" 
             aria-valuenow="${fatPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${fatPercentage.toFixed(0)}% Fat
        </div>
        <div class="progress-bar bg-info" role="progressbar" style="width: ${carbsPercentage}%" 
             aria-valuenow="${carbsPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${carbsPercentage.toFixed(0)}% Carbs
        </div>
    `);
        }

        // Add this to the updateDietTable function
        function updateDietTable() {
            let tableHTML = "";
            let totalProtein = 0, totalFat = 0, totalCarbs = 0, totalFiber = 0;

            selectedFoods.forEach((food, index) => {
                tableHTML += `<tr>
            <td>${food.foodItemID}</td>
            <td><a href='${food.foodLink}' target='_blank'>${food.foodName}</a></td>
            <td>${food.quantity}</td>
            <td>${food.scaledProtein}</td>
            <td>${food.scaledFat}</td>
            <td>${food.scaledCarbs}</td>
            <td><button type="button" class="btn w-100 rounded-pill text-white" 
                style="background-color: #14153c;" 
                onclick="removeFoodFromDiet(${index})">Remove</button></td>
        </tr>`;

                // Add to totals - ensure these are treated as numbers
                totalProtein += parseFloat(food.scaledProtein) || 0;
                totalFat += parseFloat(food.scaledFat) || 0;
                totalCarbs += parseFloat(food.scaledCarbs) || 0;
                totalFiber += parseFloat(food.scaledFiber) || 0;
            });

            // Update the UI with proper number formatting
            $("#dietTable").html(tableHTML);
            $("#calculatedProtein").text(totalProtein.toFixed(1));
            $("#calculatedFat").text(totalFat.toFixed(1));
            $("#calculatedCarbs").text(totalCarbs.toFixed(1));

            // Update selected food nutrient totals
            $("#selectedProteinGrams").text(totalProtein.toFixed(1));
            $("#selectedFatGrams").text(totalFat.toFixed(1));
            $("#selectedCarbsGrams").text(totalCarbs.toFixed(1));

            // Calculate and update calories
            updateCalorieTotals();

            // Update stacked macronutrient bar chart
            createStackedMacronutrientChart();
        }

        // Modify fetchTraineeDetails to handle the plan requirement from database
        function fetchTraineeDetails() {
            let traineeID = $("#traineeID").val();
            let planID = $("#planID").val();

            if (!traineeID) {
                alert("Please enter a Trainee ID");
                return;
            }

            $.ajax({
                url: "fetch-trainee.php",
                type: "GET",
                data: { traineeID: traineeID },
                dataType: "json",
                success: function (data) {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        // Fill trainee basic details
                        $("#traineeName").text(data.traineeName || '');
                        $("#traineeHeight").text(data.traineeHeight || '');
                        $("#traineeGender").text(data.traineeGender || '');
                        $("#traineeWeight").text(data.traineeCurrentWeight || '');
                        $("#traineeIdealWeight").text(data.traineeIdealWeight || '');

                        // Map the plan requirement to human-readable format
                        const requirementMap = {
                            "super-deficit": "Super Deficit (IBW*20)",
                            "deficit": "Calories Deficit (IBW*25)",
                            "maintenance": "Maintenance (IBW*30)",
                            "surplus": "Surplus (IBW*35)",
                            "surplus-40": "Surplus 40 (IBW*40)",
                            "super-surplus": "Super Surplus 45 (IBW*45)"
                        };

                        const planRequirement = data.traineeRequirement || '';
                        $("#traineePlanRequirement").text(requirementMap[planRequirement] || planRequirement);

                        // Store the raw requirement value in a hidden input for calculations
                        if (!$("#trainee-requirement").length) {
                            $("<input>").attr({
                                type: "hidden",
                                id: "trainee-requirement",
                                value: planRequirement
                            }).appendTo("form");
                        } else {
                            $("#trainee-requirement").val(planRequirement);
                        }

                        // Fill trainee plan requirement fields
                        $("#trainee-calorie-recommendation").text(data.traineeDailyCalorieRecommendation || '');
                        $("#trainee-daily-protein-intake").val(data.traineeDailyProteinIntake || '');
                        $("#trainee-daily-fat-intake").val(data.traineeDailyFatIntake || '');
                        $("#trainee-daily-carbs-intake").val(data.traineeDailyCarbsIntake || '');
                        $("#trainee-protein-calories").val(data.traineeProteinCalories || '');
                        $("#trainee-fat-calories").val(data.traineeFatCalories || '');
                        $("#trainee-carbs-calories").val(data.traineeCarbsCalories || '');
                        $("#trainee-protein-quantity").val(data.traineeProteinQuantity || '');
                        $("#trainee-fat-quantity").val(data.traineeFatQuantity || '');
                        $("#trainee-carbs-quantity").val(data.traineeCarbsQuantity || '');

                        $(".proteinRatio").text((data.traineeDailyProteinIntake || 0) + "%");
                        $(".fatRatio").text((data.traineeDailyFatIntake || 0) + "%");
                        $(".carbsRatio").text((data.traineeDailyCarbsIntake || 0) + "%");

                        const proteinPercent = parseFloat(data.traineeDailyProteinIntake) || 0;
                        const fatPercent = parseFloat(data.traineeDailyFatIntake) || 0;
                        const carbsPercent = parseFloat(data.traineeDailyCarbsIntake) || 0;

                        // Update text
                        $(".proteinRatio").text(proteinPercent + "%");
                        $(".fatRatio").text(fatPercent + "%");
                        $(".carbsRatio").text(carbsPercent + "%");

                        // Force width update
                        $("#proteinProgress").removeAttr("style").css("width", proteinPercent + "%");
                        $("#fatProgress").removeAttr("style").css("width", fatPercent + "%");
                        $("#carbsProgress").removeAttr("style").css("width", carbsPercent + "%");

                        // Update calculated nutrients display
                        updateNutrientCalculations();

                        // Reset the diet table when loading a new trainee
                        selectedFoods = [];
                        updateDietTable();

                        // Fetch Nutrition Plan data
                        fetchDietPlanData(traineeID, planID);

                        // Fetch existing supplements using plan ID from hidden input
                        fetchExistingSupplements(traineeID);
                        updateTotalCalories()
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching trainee details:", error);
                    alert("Error fetching trainee details. Please try again.");
                }
            });
        }

        // Function to fetch existing supplements
        function fetchExistingSupplements(traineeID) {
            // Get plan ID from hidden input field
            const planID = $("#planID").val();

            if (!planID) {
                console.error('Plan ID is required to fetch supplements');
                return;
            }

            console.log('Fetching supplements for plan ID:', planID);

            $.ajax({
                url: 'fetch-trainee-supplements.php',
                type: 'GET',
                data: { plan_id: planID },
                dataType: 'json',
                success: function (response) {
                    console.log('Received response:', response);

                    try {
                        if (response.success) {
                            // Clear existing supplements array
                            window.selectedSupplements = [];

                            // Add each supplement to the array
                            if (Array.isArray(response.supplements) && response.supplements.length > 0) {
                                console.log('Processing supplements:', response.supplements);

                                response.supplements.forEach(function (supplement) {
                                    const supplementData = {
                                        supplement_id: supplement.supplement_id,
                                        supplement_name: supplement.supplement_name,
                                        quantity: supplement.quantity,
                                        power: supplement.power,
                                        brand: supplement.brand,
                                        type: supplement.type,
                                        dosage: Array.isArray(supplement.dosage) ? supplement.dosage :
                                            (typeof supplement.dosage === 'string' ? supplement.dosage.split(',') : []),
                                        link: supplement.link || '',
                                        composition: supplement.composition || ''
                                    };

                                    console.log('Adding supplement:', supplementData);
                                    window.selectedSupplements.push(supplementData);
                                });

                                // Update the supplements table
                                updateSupplementsTable();
                                console.log('Updated supplements table with', window.selectedSupplements.length, 'supplements');
                            } else {
                                console.warn('No supplements found in response:', response);
                            }
                        } else {
                            console.error('Error in response:', response.message);
                        }
                    } catch (error) {
                        console.error('Error processing supplements data:', error);
                        console.error('Response that caused error:', response);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching supplements:', error);
                    console.error('Status:', status);
                    console.error('Response:', xhr.responseText);
                }
            });
        }

        // 1. First, modify the fetchDietPlanData function to add fetched items to selectedFoods
        function fetchDietPlanData(traineeID, planID) {
            $.ajax({
                url: 'update-diet-plan.php',
                type: 'POST',
                data: {
                    traineeID: traineeID,
                    planID: planID
                },
                success: function (response) {
                    if (response.success) {
                        var foodDetails = response.data.foodDetails;

                        // Clear any existing selected foods before populating from database
                        selectedFoods = [];

                        // Add each food item to selectedFoods array
                        foodDetails.forEach(function (item) {
                            selectedFoods.push({
                                foodItemID: item.foodId,
                                foodName: item.foodName,
                                foodLink: item.foodLink,
                                quantity: item.foodQuantity,
                                scaledProtein: item.foodProtein,
                                scaledFat: item.foodFat,
                                scaledCarbs: item.foodCarbs,
                                scaledFiber: 0, // Default if not provided in response
                                scaledCalories: (item.foodProtein * 4) + (item.foodFat * 9) + (item.foodCarbs * 4)
                            });
                        });

                        // Update the diet table with the retrieved foods
                        updateDietTable();
                    } else {
                        alert(response.message || 'Failed to load Nutrition Plan.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", status, error, xhr.responseText);
                    alert('Server error: ' + xhr.status + ' - ' + xhr.statusText + '\n' + xhr.responseText);
                }
            });
        }





        // Function to update the diet table with selected foods
        function updateDietTable() {
            // Clear existing table rows except header
            $("#dietTable tbody").empty();

            // Initialize totals
            let totalCalories = 0;
            let totalProtein = 0;
            let totalFat = 0;
            let totalCarbs = 0;

            // Add each food to the table
            selectedFoods.forEach(function (food, index) {
                // Calculate nutrition values based on quantity
                const quantityFactor = food.quantity / 100; // Convert to per quantity from per 100g
                const proteinGrams = food.protein * quantityFactor;
                const fatGrams = food.fat * quantityFactor;
                const carbsGrams = food.carbs * quantityFactor;
                const caloriesAmount = food.calories * quantityFactor;

                // Add to totals
                totalProtein += proteinGrams;
                totalFat += fatGrams;
                totalCarbs += carbsGrams;
                totalCalories += caloriesAmount;

                // Create table row
                const row = `
            <tr >
                <td>${food.name}</td>
                <td><a href='${food.foodLink}'>${food.foodLink}</a></td>
                <td>${food.quantity}g</td>
                <td>${proteinGrams.toFixed(1)}g</td>
                <td>${fatGrams.toFixed(1)}g</td>
                <td>${carbsGrams.toFixed(1)}g</td>
                <td>${caloriesAmount.toFixed(0)} kcal</td>
                <td><button type="button" class="btn w-100 rounded-pill text-white" 
                    style="background-color: #14153c;" 
                    onclick="removeFoodFromDiet(${index})">Remove</button></td>
            </tr>
        `;

                $("#dietTable tbody").append(row);
            });

            // Update total row
            $("#totalProtein").text(totalProtein.toFixed(1) + "g");
            $("#totalFat").text(totalFat.toFixed(1) + "g");
            $("#totalCarbs").text(totalCarbs.toFixed(1) + "g");
            $("#totalCalories").text(totalCalories.toFixed(0) + " kcal");

            // Update the progress information
            updateNutrientProgress();
        }

        // Function to update nutrient progress bars and difference information
        function updateNutrientProgress() {
            // Get target values from the page
            const targetCalories = parseFloat($(".targetTotalCalories").text()) || 0;
            const targetProtein = parseFloat($(".targetProteinGrams").text()) || 0;
            const targetFat = parseFloat($(".targetFatGrams").text()) || 0;
            const targetCarbs = parseFloat($(".targetCarbsGrams").text()) || 0;

            // Get current totals
            const currentProtein = parseFloat($("#totalProtein").text()) || 0;
            const currentFat = parseFloat($("#totalFat").text()) || 0;
            const currentCarbs = parseFloat($("#totalCarbs").text()) || 0;
            const currentCalories = parseFloat($("#totalCalories").text()) || 0;

            // Calculate differences
            const calorieDiff = currentCalories - targetCalories;
            const proteinDiff = currentProtein - targetProtein;
            const fatDiff = currentFat - targetFat;
            const carbsDiff = currentCarbs - targetCarbs;

            // Update difference displays
            $("#calorieDifference").text(calorieDiff.toFixed(0) + " kcal");
            $("#proteinDifference").text(proteinDiff.toFixed(1) + "g");
            $("#fatDifference").text(fatDiff.toFixed(1) + "g");
            $("#carbsDifference").text(carbsDiff.toFixed(1) + "g");

            // Apply color based on whether we've met, exceeded, or fallen short of targets
            $(".difference").each(function () {
                const value = parseFloat($(this).text());
                if (value > 0) {
                    $(this).removeClass("text-danger text-success").addClass("text-warning");
                } else if (value < 0) {
                    $(this).removeClass("text-warning text-success").addClass("text-danger");
                } else {
                    $(this).removeClass("text-danger text-warning").addClass("text-success");
                }
            });

            // Update progress bars
            if (targetCalories > 0) {
                const caloriesPercent = Math.min((currentCalories / targetCalories) * 100, 100);
                $("#caloriesProgress").css("width", caloriesPercent + "%");
            }

            if (targetProtein > 0) {
                const proteinPercent = Math.min((currentProtein / targetProtein) * 100, 100);
                $("#proteinFoodProgress").css("width", proteinPercent + "%");
            }

            if (targetFat > 0) {
                const fatPercent = Math.min((currentFat / targetFat) * 100, 100);
                $("#fatFoodProgress").css("width", fatPercent + "%");
            }

            if (targetCarbs > 0) {
                const carbsPercent = Math.min((currentCarbs / targetCarbs) * 100, 100);
                $("#carbsFoodProgress").css("width", carbsPercent + "%");
            }
        }

        // Function to update nutrient progress bars
        function updateNutrientProgress() {
            // Calculate total nutrients from selected foods
            let totalProtein = 0;
            let totalFat = 0;
            let totalCarbs = 0;
            let totalCalories = 0;

            selectedFoods.forEach(food => {
                const quantity = parseFloat(food.quantity);
                totalProtein += (food.protein * quantity / 100);
                totalFat += (food.fat * quantity / 100);
                totalCarbs += (food.carbs * quantity / 100);
                totalCalories += (food.protein * 4 + food.fat * 9 + food.carbs * 4) * quantity / 100;
            });

            // Update display
            $("#selectedProteinGrams").text(totalProtein.toFixed(1));
            $("#selectedFatGrams").text(totalFat.toFixed(1));
            $("#selectedCarbsGrams").text(totalCarbs.toFixed(1));
            $("#selectedTotalCalories").text(totalCalories.toFixed(0));

            // Calculate and update progress percentages
            const targetProtein = parseFloat($(".targetProteinGrams").text()) || 1;
            const targetFat = parseFloat($(".targetFatGrams").text()) || 1;
            const targetCarbs = parseFloat($(".targetCarbsGrams").text()) || 1;
            const targetCalories = parseFloat($(".targetTotalCalories").text()) || 1;

            const proteinProgress = Math.min(100, (totalProtein / targetProtein) * 100);
            const fatProgress = Math.min(100, (totalFat / targetFat) * 100);
            const carbsProgress = Math.min(100, (totalCarbs / targetCarbs) * 100);
            const caloriesProgress = Math.min(100, (totalCalories / targetCalories) * 100);

            $("#selectedProteinProgress").css("width", proteinProgress + "%");
            $("#selectedFatProgress").css("width", fatProgress + "%");
            $("#selectedCarbsProgress").css("width", carbsProgress + "%");
            $("#selectedCaloriesProgress").css("width", caloriesProgress + "%");
        }

        function updateMacrosDisplay() {
            const proteinPercent = parseFloat($("#trainee-daily-protein-intake").val()) || 0;
            const fatPercent = parseFloat($("#trainee-daily-fat-intake").val()) || 0;
            const carbsPercent = parseFloat($("#trainee-daily-carbs-intake").val()) || 0;

            // Update text
            $(".proteinRatio").text(proteinPercent + "%");
            $(".fatRatio").text(fatPercent + "%");
            $(".carbsRatio").text(carbsPercent + "%");

            // Update progress bar widths
            $("#proteinProgress").css("width", proteinPercent + "%");
            $("#fatProgress").css("width", fatPercent + "%");
            $("#carbsProgress").css("width", carbsPercent + "%");
        }

        // Bind input event to each relevant field
        $("#trainee-daily-protein-intake, #trainee-daily-fat-intake, #trainee-daily-carbs-intake").on("input", updateMacrosDisplay);


        // Function to calculate and update calorie totals based on macros
        function updateCalorieTotals() {
            // Get the current macronutrient values
            const totalProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const totalFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const totalCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;

            // Calculate calories (protein: 4cal/g, fat: 9cal/g, carbs: 4cal/g)
            const proteinCalories = totalProtein * 4;
            const fatCalories = totalFat * 9;
            const carbsCalories = totalCarbs * 4;

            // Sum total calories
            const totalCalories = proteinCalories + fatCalories + carbsCalories;

            // Update the UI
            $("#selectedTotalCalories").text(totalCalories.toFixed(0));
            $("#calculatedCalories").text(totalCalories.toFixed(0));

            // Update progress bars
            const targetCalories = parseFloat($(".targetTotalCalories").text()) || 0;
            if (targetCalories > 0) {
                const caloriesPercent = Math.min(100, (totalCalories / targetCalories) * 100);
                $("#selectedCaloriesProgress").css("width", caloriesPercent + "%");
                $("#calorieProgress").css("width", caloriesPercent + "%").attr("aria-valuenow", caloriesPercent);
            }

            // Calculate and show calorie difference
            const calorieDiff = totalCalories - targetCalories;
            if (calorieDiff !== 0 && !isNaN(calorieDiff) && targetCalories > 0) {
                $("#calorieDiff").html(
                    `<span class="${calorieDiff > 0 ? 'text-danger' : 'text-warning'}">
                (${calorieDiff > 0 ? '+' : ''}${calorieDiff.toFixed(0)} kcal)
            </span>`
                );
            } else {
                $("#calorieDiff").html('');
            }
        }

        // Calculate nutrient values based on selected plan and inputs
        function updateNutrientCalculations() {
            const requirementPlan = $("#trainee-requirement").val();
            const idealWeight = parseFloat($("#traineeIdealWeight").text()) || 0;

            if (!requirementPlan || idealWeight === 0) return;

            let calorieMultiplier = 0;

            // Set calorie multiplier based on selected plan
            switch (requirementPlan) {
                case "super-deficit": calorieMultiplier = 20; break;
                case "deficit": calorieMultiplier = 25; break;
                case "maintenance": calorieMultiplier = 30; break;
                case "surplus": calorieMultiplier = 35; break;
                case "surplus-40": calorieMultiplier = 40; break;
                case "super-surplus": calorieMultiplier = 45; break;
                default: calorieMultiplier = 0;
            }

            if (calorieMultiplier > 0) {
                // Calculate recommended calories
                const calories = idealWeight * calorieMultiplier;
                $("#trainee-calorie-recommendation").val(calories.toFixed(0));

                // Get protein, fat, carbs percentages
                const proteinPercentage = parseFloat($("#trainee-daily-protein-intake").val()) || 30;
                const fatPercentage = parseFloat($("#trainee-daily-fat-intake").val()) || 35;
                const carbsPercentage = parseFloat($("#trainee-daily-carbs-intake").val()) || 35;

                // Calculate calories from each macronutrient
                const proteinCalories = calories * (proteinPercentage / 100);
                const fatCalories = calories * (fatPercentage / 100);
                const carbsCalories = calories * (carbsPercentage / 100);

                // Update calorie fields
                $("#trainee-protein-calories").val(proteinCalories.toFixed(0));
                $("#trainee-fat-calories").val(fatCalories.toFixed(0));
                $("#trainee-carbs-calories").val(carbsCalories.toFixed(0));

                // Calculate grams (protein: 4cal/g, fat: 9cal/g, carbs: 4cal/g)
                const proteinGrams = proteinCalories / 4;
                const fatGrams = fatCalories / 9;
                const carbsGrams = carbsCalories / 4;

                // Update quantity fields
                $("#trainee-protein-quantity").val(proteinGrams.toFixed(0));
                $("#trainee-fat-quantity").val(fatGrams.toFixed(0));
                $("#trainee-carbs-quantity").val(carbsGrams.toFixed(0));

                // Update target values for progress bars
                $(".targetProteinGrams").text(proteinGrams.toFixed(0));
                $(".targetFatGrams").text(fatGrams.toFixed(0));
                $(".targetCarbsGrams").text(carbsGrams.toFixed(0));
                $(".targetTotalCalories").text(calories.toFixed(0));
            }
        }

        // Fetch food items from the server
        function fetchFoodItems() {
            $.get("fetch-food-items.php", function (data) {
                foodItems = JSON.parse(data);
                let options = "<option value=''>Select Food</option>";
                foodItems.forEach((food) => {
                    options += `<option value="${food.foodItemID}" 
                data-protein="${food.foodProtein}" 
                data-fat="${food.foodFat}" 
                data-carbs="${food.foodCarbs}" 
                data-fiber="${food.foodFiber}"
                data-calories="${food.foodCalories}"
                data-quantity="${food.foodQuantity}">${food.foodName}</option>`;
                });
                $("#foodSelect").html(options);
            });
        }

        // Add selected food to Nutrition Plan
        // Fix the addFoodToDiet function to properly calculate calories
        // 2. Ensure addFoodToDiet correctly adds items to the selectedFoods array
        function addFoodToDiet() {
            let foodItemID = $("#foodSelect").val();
            let quantity = parseInt($("#foodQuantity").val());

            if (!foodItemID || isNaN(quantity) || quantity < 1) {
                alert("Please select a food item and enter a valid quantity");
                return;
            }

            // Find the selected food item
            let food = foodItems.find((f) => f.foodItemID == foodItemID);
            if (!food) {
                console.error("Food item not found:", foodItemID);
                return;
            }

            // Calculate the nutrients based on quantity ratio
            const defaultQuantity = parseFloat(food.foodQuantity) || 100; // Default to 100g if not specified
            const ratio = quantity / defaultQuantity;

            // Calculate scaled values
            const scaledProtein = parseFloat((parseFloat(food.foodProtein) * ratio).toFixed(1)) || 0;
            const scaledFat = parseFloat((parseFloat(food.foodFat) * ratio).toFixed(1)) || 0;
            const scaledCarbs = parseFloat((parseFloat(food.foodCarbs) * ratio).toFixed(1)) || 0;
            const scaledFiber = parseFloat((parseFloat(food.foodFiber) * ratio).toFixed(1)) || 0;

            // Calculate calories from macros (protein: 4cal/g, fat: 9cal/g, carbs: 4cal/g)
            const scaledCalories = (scaledProtein * 4) + (scaledFat * 9) + (scaledCarbs * 4);

            // Add to selected foods with scaled nutrients
            selectedFoods.push({
                foodItemID: food.foodItemID,
                foodName: food.foodName,
                foodLink: food.foodLink,
                quantity: quantity,
                protein: food.foodProtein,
                fat: food.foodFat,
                carbs: food.foodCarbs,
                fiber: food.foodFiber,
                calories: food.foodCalories,
                scaledProtein: scaledProtein,
                scaledFat: scaledFat,
                scaledCarbs: scaledCarbs,
                scaledFiber: scaledFiber,
                scaledCalories: scaledCalories
            });

            // Update the diet table
            updateDietTable();

            // Reset selection
            $("#foodSelect").val("");
            $("#foodQuantity").val(1);
        }

        // Remove food from Nutrition Plan
        function removeFoodFromDiet(index) {
            // Remove the food at the specific index
            selectedFoods.splice(index, 1);
            updateDietTable();
        }

        // Update the diet table with selected foods
        function updateDietTable() {
            let tableHTML = "";
            let totalProtein = 0, totalFat = 0, totalCarbs = 0, totalFiber = 0, totalCalories = 0;

            selectedFoods.forEach((food, index) => {
                // Add to totals
                totalProtein += parseFloat(food.scaledProtein) || 0;
                totalFat += parseFloat(food.scaledFat) || 0;
                totalCarbs += parseFloat(food.scaledCarbs) || 0;
                totalFiber += parseFloat(food.scaledFiber) || 0;
                totalCalories += parseFloat(food.scaledCalories) || 0;

                // Create table row
                tableHTML += `<tr>
            <td>${food.foodItemID}</td>
            <td><a href='${food.foodLink}' target='_blank'>${food.foodName}</a></td>
            <td>${food.quantity}</td>
            <td>${food.scaledProtein.toFixed(1)}</td>
            <td>${food.scaledFat.toFixed(1)}</td>
            <td>${food.scaledCarbs.toFixed(1)}</td>
            <td><button type="button" class="btn w-100 rounded-pill text-white" 
                style="background-color: #14153c;" 
                onclick="removeFoodFromDiet(${index})">Remove</button></td>
        </tr>`;
            });

            // Update the UI with proper number formatting
            $("#dietTable").html(tableHTML);

            // Update selected food nutrient totals
            $("#selectedProteinGrams").text(totalProtein.toFixed(1));
            $("#selectedFatGrams").text(totalFat.toFixed(1));
            $("#selectedCarbsGrams").text(totalCarbs.toFixed(1));
            $("#selectedTotalCalories").text(totalCalories.toFixed(0));

            // Update progress bars
            updateNutrientProgressBars();
        }



        // Save the Nutrition Plan
        function updateDietPlan() {
            let traineeID = $("#traineeID").val();
            const planID = $("#planID").val();

            console.log('Starting update with traineeID:', traineeID, 'planID:', planID);

            if (!traineeID || !planID) {
                alert("Please fetch trainee and plan details first");
                return;
            }

            if (selectedFoods.length === 0) {
                alert("Please add at least one food item to the Nutrition Plan");
                return;
            }

            const proteinPercentage = parseFloat($("#trainee-daily-protein-intake").val()) || 0;
            const fatPercentage = parseFloat($("#trainee-daily-fat-intake").val()) || 0;
            const carbsPercentage = parseFloat($("#trainee-daily-carbs-intake").val()) || 0;

            if (proteinPercentage + fatPercentage + carbsPercentage !== 100) {
                alert("Protein, Fat, and Carbs percentages must total 100%");
                return;
            }

            // Prepare trainee data
            const traineeData = {
                traineeDailyCalorieRecommendation: parseFloat($("#trainee-calorie-recommendation").val()) || 0,
                traineeDailyProteinIntake: proteinPercentage,
                traineeDailyFatIntake: fatPercentage,
                traineeDailyCarbsIntake: carbsPercentage,
                traineeProteinCalories: parseFloat($("#trainee-protein-calories").val()) || 0,
                traineeFatCalories: parseFloat($("#trainee-fat-calories").val()) || 0,
                traineeCarbsCalories: parseFloat($("#trainee-carbs-calories").val()) || 0,
                traineeProteinQuantity: parseFloat($("#trainee-protein-quantity").val()) || 0,
                traineeFatQuantity: parseFloat($("#trainee-fat-quantity").val()) || 0,
                traineeCarbsQuantity: parseFloat($("#trainee-carbs-quantity").val()) || 0
            };

            // Prepare plan data
            const planData = {
                planRequirement: $("#trainee-requirement").val(),
                planCalorieRecommendation: parseFloat($("#trainee-calorie-recommendation").val()) || 0,
                planProteinIntake: proteinPercentage,
                planFatIntake: fatPercentage,
                planCarbsIntake: carbsPercentage,
                planProteinCalories: parseFloat($("#trainee-protein-calories").val()) || 0,
                planFatCalories: parseFloat($("#trainee-fat-calories").val()) || 0,
                planCarbsCalories: parseFloat($("#trainee-carbs-calories").val()) || 0,
                planProteinQuantity: parseFloat($("#trainee-protein-quantity").val()) || 0,
                planFatQuantity: parseFloat($("#trainee-fat-quantity").val()) || 0,
                planCarbsQuantity: parseFloat($("#trainee-carbs-quantity").val()) || 0
            };

            // Prepare food items data
            const foodItemsData = selectedFoods.map(food => ({
                foodItemID: food.foodItemID,
                foodName: food.foodName,
                foodLink: food.foodLink,
                quantity: food.quantity,
                protein: food.scaledProtein,
                fat: food.scaledFat,
                carbs: food.scaledCarbs,
                fiber: food.scaledFiber,
                calories: food.scaledCalories
            }));

            // Log the data being sent
            console.log('Sending trainee data:', traineeData);
            console.log('Sending plan data:', planData);
            console.log('Sending food items:', foodItemsData);
            console.log('Sending supplements:', window.selectedSupplements);

            $("#saveButton").html('<span class="spinner-border spinner-border-sm"></span> Updating...');
            $("#saveButton").prop('disabled', true);

            $.ajax({
                url: "update-calculation1-data.php",
                type: "POST",
                data: {
                    trainee_id: traineeID,
                    plan_id: planID,
                    trainee_data: JSON.stringify(traineeData),
                    plan_data: JSON.stringify(planData),
                    food_items: JSON.stringify(foodItemsData),
                    supplements: JSON.stringify(window.selectedSupplements)
                },
                dataType: 'json',
                success: function (response) {
                    console.log('Server response:', response);

                    if (response && response.success) {
                        alert("All data updated successfully!");
                        // Optionally refresh the page
                        window.location = "./view-reports.php";
                    } else {
                        const errorMessage = response && response.message ? response.message : "Update failed. Please try again.";
                        console.error('Update failed:', errorMessage);
                        alert(errorMessage);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });

                    let errorMessage = "Server error while updating";
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response && response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        console.error("Error parsing error response:", e);
                    }
                    alert(errorMessage);
                },
                complete: function () {
                    $("#saveButton").html('Update Nutrition Plan');
                    $("#saveButton").prop('disabled', false);
                }
            });
        }



        // Reset the form fields after saving
        function resetForm() {
            $("#traineeID").val('');
            $("#traineeName").text('');
            $("#traineeHeight").text('');
            $("#traineeGender").text('');
            $("#traineeWeight").text('');
            $("#traineeIdealWeight").text('');
            $("#trainee-requirement").val('');
            $("#trainee-calorie-recommendation").val('');
            $("#trainee-daily-protein-intake").val('');
            $("#trainee-daily-fat-intake").val('');
            $("#trainee-daily-carbs-intake").val('');
            $("#trainee-protein-calories").val('');
            $("#trainee-fat-calories").val('');
            $("#trainee-carbs-calories").val('');
            $("#trainee-protein-quantity").val('');
            $("#trainee-fat-quantity").val('');
            $("#trainee-carbs-quantity").val('');
            $("#foodSelect").val('');
            $("#foodQuantity").val(1);

            // Reset the progress bars
            $("#selectedProteinProgress").css("width", "0%");
            $("#selectedFatProgress").css("width", "0%");
            $("#selectedCarbsProgress").css("width", "0%");
            $("#selectedCaloriesProgress").css("width", "0%");
        }

        // Function to update the calorie progress and display the difference
        function updateCalorieProgress() {
            const totalCalories = parseFloat($("#selectedTotalCalories").text()) || 0;
            const requiredCalories = parseFloat($(".targetTotalCalories").text()) || 0;

            if (requiredCalories > 0) {
                const caloriesPercent = Math.min(100, (totalCalories / requiredCalories) * 100);
                $("#calorieProgress").css("width", caloriesPercent + "%");
            }
        }

        // Initialize when document is ready
        $(document).ready(function () {
            // Fetch food items
            fetchFoodItems();

            // Set up event listeners
            $("#foodSelect").on("change", function () {
                let foodItemID = $(this).val();
                if (!foodItemID) {
                    $("#foodQuantity").val(1);
                    return;
                }

                const selectedOption = $(this).find("option:selected");
                const defaultQuantity = selectedOption.data("quantity") || 1;
                $("#foodQuantity").val(defaultQuantity);
            });

            // Set up event listeners for nutrient calculation updates
            $("#trainee-requirement").on("change", updateNutrientCalculations);
            $("#trainee-daily-protein-intake, #trainee-daily-fat-intake, #trainee-daily-carbs-intake").on("input", function () {
                // Ensure percentages add up to 100%
                const protein = parseFloat($("#trainee-daily-protein-intake").val()) || 0;
                const fat = parseFloat($("#trainee-daily-fat-intake").val()) || 0;
                const carbs = parseFloat($("#trainee-daily-carbs-intake").val()) || 0;

                const total = protein + fat + carbs;
                if (total > 0) {
                    $("#total-percentage").text(total.toFixed(0));
                }

                // Recalculate nutrient values
                updateNutrientCalculations();
            });

            // Initialize array to store supplements
            window.selectedSupplements = [];

            // Function to update supplements table
            window.updateSupplementsTable = function () {
                const supplementTable = $('#supplementTable');
                supplementTable.empty();

                if (!window.selectedSupplements || window.selectedSupplements.length === 0) {
                    console.log('No supplements to display');
                    return;
                }

                console.log('Updating supplements table with', window.selectedSupplements.length, 'supplements');

                window.selectedSupplements.forEach(function (supplement, index) {
                    const dosageText = Array.isArray(supplement.dosage) ? supplement.dosage.join(', ') : supplement.dosage;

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


                    // Add remove button
                    const removeBtn = $('<button>')
                        .addClass('btn w-100 rounded-pill text-white')
                        .html('Remove')
                        .css('background-color', '#14153c')
                        .on('click', function () {
                            window.selectedSupplements.splice(index, 1);
                            window.updateSupplementsTable();
                        });

                    row.append($('<td>').append(removeBtn));
                    supplementTable.append(row);
                });

                console.log('Supplements table updated successfully');
            };

            // Load supplements from the database when the page loads
            loadSupplements();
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

    <!-- Suppliment Script -->
    <script>
        $(document).ready(function () {
            let formCount = 1;

            // Load supplements from the database when the page loads
            loadSupplements();

            // Function to load supplements from the database
            function loadSupplements() {
                $.ajax({
                    url: 'fetch-supplements.php', // Your existing endpoint
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        // Store supplements data globally (just IDs and names for the dropdown)
                        window.supplementsData = data;

                        // Populate all supplement select dropdowns with data
                        $('.supplement-select').each(function () {
                            populateDropdown($(this), data);
                        });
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

            // Add change event for supplement selection
            $(document).on("change", ".supplement-select", function () {
                const formIndex = $(this).data("form-index");
                const supplementId = $(this).val();

                if (supplementId) {
                    // We need to fetch the supplement details since our dropdown only has id and name
                    fetchSupplementDetails(supplementId, formIndex);
                } else {
                    // Clear the fields if no supplement is selected
                    clearSupplementFields(formIndex);
                }
            });

            // Function to fetch supplement details from server
            function fetchSupplementDetails(supplementId, formIndex) {
                $.ajax({
                    url: 'fetch-supplement-data.php',
                    type: 'GET',
                    data: { id: supplementId },
                    dataType: 'json',
                    success: function (data) {
                        if (data) {
                            // Store the supplement select element
                            const supplementSelect = formIndex === 1 ?
                                $('#supplementSelect') : $(`#supplementSelect-${formIndex}`);

                            // Store link and composition as data attributes
                            supplementSelect.data('link', data.link || '');
                            supplementSelect.data('composition', data.composition || '');

                            // Calculate base power for later use with quantity changes
                            if (data.power) {
                                const match = data.power.match(/(\d+(\.\d+)?)/);
                                if (match) {
                                    const basePowerVal = parseFloat(match[1]);
                                    const quantity = parseInt(data.quantity) || 1;
                                    supplementSelect.data('base-power', basePowerVal / quantity);
                                }
                            }

                            // Populate form fields
                            const formData = {
                                quantity: data.quantity || 1,
                                power: data.power || '',
                                brand: data.brand || '',
                                type: data.type || ''
                            };

                            setSupplementFormValues(formIndex, formData);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching supplement details:', error);
                        console.log(xhr.responseText); // Log the actual response for debugging
                    }
                });
            }

            // Set values in the supplement form
            function setSupplementFormValues(formIndex, data) {
                // Handle first form's special case
                if (formIndex === 1) {
                    $('#quantitySelect').val(data.quantity || '');
                    $('#powerSelect').val(data.power || '');
                    $('#brandSelect').val(data.brand || '');
                    $('#typeSelect').val(data.type || '');
                    $('#brandSelectHidden-1').val(data.brand || '');
                } else {
                    // Handle additional forms
                    $(`#quantitySelect-${formIndex}`).val(data.quantity || 1);

                    // Set power value
                    let powerValue = data.power || '';
                    if (data.basePower) {
                        const quantity = $(`#quantitySelect-${formIndex}`).val() || 1;
                        powerValue = Math.round(data.basePower * quantity) + " Capsule";
                    }
                    $(`#powerSelect-${formIndex}`).val(powerValue);

                    // Set brand values
                    $(`#brandSelect-${formIndex}`).val(data.brand || '');
                    $(`#brandSelectHidden-${formIndex}`).val(data.brand || '');

                    //set type values
                    $(`#typeSelect-${formIndex}`).val(data.type || '');
                }

                // Update power field based on quantity
                updatePowerField(formIndex);
            }

            // Clear supplement fields
            function clearSupplementFields(formIndex) {
                if (formIndex === 1) {
                    $('#quantitySelect').val(1);
                    $('#powerSelect').val('');
                    $('#brandSelect').val('');
                    $('#typeSelect').val('');
                    $('#brandSelectHidden-1').val('');
                } else {
                    $(`#quantitySelect-${formIndex}`).val(1);
                    $(`#powerSelect-${formIndex}`).val('');
                    $(`#brandSelect-${formIndex}`).val('');
                    $(`#typeSelect-${formIndex}`).val('');
                    $(`#brandSelectHidden-${formIndex}`).val('');
                }
            }

            // Update power field based on quantity
            function updatePowerField(formIndex) {
                const supplementSelect = formIndex === 1 ?
                    $('#supplementSelect') : $(`#supplementSelect-${formIndex}`);
                const quantitySelect = formIndex === 1 ?
                    $('#quantitySelect') : $(`#quantitySelect-${formIndex}`);
                const powerSelect = formIndex === 1 ?
                    $('#powerSelect') : $(`#powerSelect-${formIndex}`);

                const supplementId = supplementSelect.val();
                const quantity = parseInt(quantitySelect.val()) || 1;

                if (supplementId) {
                    const powerVal = powerSelect.val();
                    if (powerVal) {
                        // Improved regex to handle "X Capsule" format
                        const match = powerVal.match(/(\d+)(\s*.*)?/);
                        if (match) {
                            // Get the current quantity to calculate base power
                            const currentQuantity = quantity;
                            // Extract just the numeric value
                            const currentPower = parseFloat(match[1]);
                            // Get the unit part (including "Capsule")
                            const unit = match[2] || '';

                            // Find the singular base power per capsule
                            // Check if we have stored the original base power
                            let basePower;
                            if (supplementSelect.data('base-power')) {
                                basePower = supplementSelect.data('base-power');
                            } else {
                                // Calculate and store base power if not already stored
                                basePower = currentPower / currentQuantity;
                                supplementSelect.data('base-power', basePower);
                            }

                            // Calculate new power based on quantity
                            const newPower = Math.round(basePower * quantity) + unit;
                            powerSelect.val(newPower);
                        }
                    }
                }
            }

            // Handle quantity change to update power field
            $(document).on('change', '.quantity-select', function () {
                // Get the form index from data attribute or from the ID
                const formIndex = $(this).data('form-index') ||
                    ($(this).attr('id') === 'quantitySelect' ? 1 :
                        parseInt($(this).attr('id').replace('quantitySelect-', '')));

                updatePowerField(formIndex);
            });

            // Handle "Add More Supplement" button click
            $('#addMoreSupplementBtn').click(function () {
                formCount++;

                // Clone the first form and update its attributes
                const newForm = $('#supplement-form-1').clone();
                newForm.attr('id', 'supplement-form-' + formCount);

                // Update form elements' IDs and attributes
                newForm.find('.supplement-select').attr({
                    'id': 'supplementSelect-' + formCount,
                    'data-form-index': formCount
                }).val('');

                newForm.find('.quantity-select').attr({
                    'id': 'quantitySelect-' + formCount,
                    'data-form-index': formCount
                }).val(1);

                newForm.find('.power-select').attr({
                    'id': 'powerSelect-' + formCount,
                    'data-form-index': formCount
                }).val('');

                newForm.find('.brand-select').attr({
                    'id': 'brandSelect-' + formCount,
                    'data-form-index': formCount
                }).val('');

                newForm.find('.type-select').attr({
                    'id': 'typeSelect-' + formCount,
                    'data-form-index': formCount
                }).val('');

                // Add hidden brand field if not already present
                if (newForm.find('#brandSelectHidden-' + formCount).length === 0) {
                    newForm.append('<input type="hidden" id="brandSelectHidden-' + formCount + '" name="brandSelectHidden-' + formCount + '">');
                }

                // Update checkboxes
                newForm.find('input[type="checkbox"]').each(function () {
                    const oldId = $(this).attr('id');
                    const newId = oldId.replace('-1', '-' + formCount);
                    $(this).attr('id', newId).attr('name', 'dosage-' + formCount + '[]').prop('checked', false);
                    $(this).next('label').attr('for', newId);
                });

                // Add a remove button for this form
                const removeBtn = $('<button type="button" class="btn btn-danger remove-form mb-3 rounded-pill"><i class="mdi mdi-minus"></i> Remove</button>');
                newForm.append(removeBtn);

                // Append the new form to the container
                $('#supplement-form').append(newForm);

                // Initialize the structure for the new form
                initializeFormStructure();
            });

            // Handle form removal
            $(document).on('click', '.remove-form', function () {
                $(this).closest('.supplement-form').remove();
            });

            // Initialize the form structure
            function initializeFormStructure() {
                // Make brand fields read-only
                $('.brand-select').prop('readonly', true);

                // Add hidden fields for brand if not present
                $('.supplement-form').each(function () {
                    const formIndex = $(this).attr('id').split('-')[2];
                    if ($('#brandSelectHidden-' + formIndex).length === 0) {
                        $(this).append('<input type="hidden" id="brandSelectHidden-' + formIndex + '" name="brandSelectHidden-' + formIndex + '">');
                    }
                });
            }

            // Add Save button if it doesn't exist
            if ($('#saveSupplements').length === 0) {
                $('<button type="button" id="saveSupplements" class="btn rounded-pill text-white w-50 mx-2" style="background-color: #35ADB0;"><i class="mdi mdi-content-save"></i> Save Supplements</button>')
                    .insertAfter('#addMoreSupplementBtn');
            }

            // Modified saveSupplements function to correctly get the trainee ID
            $(document).on('click', '#saveSupplements', function () {
                // Get trainee ID directly from the traineeID input field
                let traineeId = $("#traineeID").val();

                if (!traineeId) {
                    alert('No trainee selected. Please select a trainee first.');
                    return;
                }

                // Collect data from all supplement forms
                let supplementsData = [];

                $('.supplement-form').each(function () {
                    const formIndex = $(this).attr('id').split('-')[2];
                    const supplementSelect = formIndex === '1' ?
                        $('#supplementSelect') : $(`#supplementSelect-${formIndex}`);
                    const quantitySelect = formIndex === '1' ?
                        $('#quantitySelect') : $(`#quantitySelect-${formIndex}`);
                    const powerSelect = formIndex === '1' ?
                        $('#powerSelect') : $(`#powerSelect-${formIndex}`);
                    const brandSelect = formIndex === '1' ?
                        $('#brandSelect') : $(`#brandSelect-${formIndex}`);
                    const typeSelect = formIndex === '1' ?
                        $('#typeSelect') : $(`#typeSelect-${formIndex}`);

                    // Get selected dosages
                    const selectedDosages = [];
                    $(`input[name="dosage-${formIndex}[]"]:checked`).each(function () {
                        selectedDosages.push($(this).val());
                    });

                    // Get supplement ID and name
                    const supplementId = supplementSelect.val();
                    let supplementName = '';

                    // Find supplement name from the selected ID
                    if (supplementId && window.supplementsData) {
                        const supplement = window.supplementsData.find(s => s.id == supplementId);
                        if (supplement) {
                            supplementName = supplement.supplementName;
                        }
                    }

                    // Get link and composition from data attributes
                    const supplementLink = supplementSelect.data('link') || '';
                    const supplementComposition = supplementSelect.data('composition') || '';

                    // Only add if a supplement is selected
                    if (supplementId) {
                        supplementsData.push({
                            supplement_id: supplementId,
                            supplement_name: supplementName,
                            quantity: quantitySelect.val(),
                            power: powerSelect.val(),
                            brand: brandSelect.val(),
                            type: typeSelect.val(),
                            dosage: selectedDosages, // Store as an array instead of a string
                            link: supplementLink,
                            composition: supplementComposition
                        });
                    }
                });

                // If no supplements are selected, show an error
                if (supplementsData.length === 0) {
                    alert('Please select at least one supplement');
                    return;
                }

                // Show loading indicator
                const saveBtn = $('#saveSupplements');
                const originalText = saveBtn.html();
                saveBtn.html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
                saveBtn.prop('disabled', true);

                // Send data to server
                $.ajax({
                    url: 'save-supplements.php',
                    type: 'POST',
                    data: {
                        supplements: JSON.stringify(supplementsData),
                        trainee_id: traineeId
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            alert(response.message);
                            // Remove the $('#generateBtn').click(); line since it doesn't appear to exist in this context

                            // Reset the supplement forms
                            $('.supplement-form').each(function (index) {
                                if (index > 0) {
                                    $(this).remove();
                                }
                            });

                            $('#supplementSelect').val('');
                            $('#quantitySelect').val(1);
                            $('#powerSelect').val('');
                            $('#brandSelect').val('');
                            $('#typeSelect').val('');
                            $('input[name="dosage-1[]"]').prop('checked', false);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error saving supplements:', error);

                        // Try to get a more detailed error message
                        let errorMessage = 'An error occurred while saving supplements';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response && response.message) {
                                errorMessage = response.message;
                            }
                        } catch (e) {
                            // If response is not valid JSON, use the status text
                            errorMessage = xhr.status + ': ' + xhr.statusText;
                        }

                        alert('Error: ' + errorMessage);
                    },
                    complete: function () {
                        // Restore button state
                        saveBtn.html(originalText);
                        saveBtn.prop('disabled', false);
                    }
                });
            });

            // Remove the getTraineeIdFromUrl function as it's not needed anymore





            // Initialize form structure on page load
            initializeFormStructure();
        });
    </script>

    <!-- Suppliment Script -->
    <script>
        $(document).ready(function () {
            // Initialize array to store supplements
            window.selectedSupplements = [];

            // Function to load supplements from the database
            function loadSupplements() {
                $.ajax({
                    url: 'fetch-supplements.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        // Store supplements data globally (just IDs and names for the dropdown)
                        window.supplementsData = data;

                        // Populate supplement select dropdown with data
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

            // Function to update supplements table
            window.updateSupplementsTable = function () {
                const supplementTable = $('#supplementTable');
                supplementTable.empty();

                if (!window.selectedSupplements || window.selectedSupplements.length === 0) {
                    console.log('No supplements to display');
                    return;
                }

                console.log('Updating supplements table with', window.selectedSupplements.length, 'supplements');

                window.selectedSupplements.forEach(function (supplement, index) {
                    const dosageText = Array.isArray(supplement.dosage) ? supplement.dosage.join(', ') : supplement.dosage;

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


                    // Add remove button
                    const removeBtn = $('<button>')
                        .addClass('btn w-100 rounded-pill text-white')
                        .html('Remove')
                        .css('background-color', '#14153c')
                        .on('click', function () {
                            window.selectedSupplements.splice(index, 1);
                            window.updateSupplementsTable();
                        });

                    row.append($('<td>').append(removeBtn));
                    supplementTable.append(row);
                });

                console.log('Supplements table updated successfully');
            };

            // Function to fetch existing supplements
            window.fetchExistingSupplements = function (traineeID) {
                // Get plan ID from hidden input field
                const planID = $("#planID").val();

                if (!planID) {
                    console.error('Plan ID is required to fetch supplements');
                    return;
                }

                console.log('Fetching supplements for plan ID:', planID);

                $.ajax({
                    url: 'fetch-trainee-supplements.php',
                    type: 'GET',
                    data: { plan_id: planID },
                    dataType: 'json',
                    success: function (response) {
                        console.log('Received response:', response);

                        try {
                            if (response.success) {
                                // Clear existing supplements array
                                window.selectedSupplements = [];

                                // Add each supplement to the array
                                if (Array.isArray(response.supplements) && response.supplements.length > 0) {
                                    console.log('Processing supplements:', response.supplements);

                                    response.supplements.forEach(function (supplement) {
                                        const supplementData = {
                                            supplement_id: supplement.supplement_id,
                                            supplement_name: supplement.supplement_name,
                                            quantity: supplement.quantity,
                                            power: supplement.power,
                                            brand: supplement.brand,
                                            type: supplement.type,
                                            dosage: Array.isArray(supplement.dosage) ? supplement.dosage :
                                                (typeof supplement.dosage === 'string' ? supplement.dosage.split(',') : []),
                                            link: supplement.link || '',
                                            composition: supplement.composition || ''
                                        };

                                        console.log('Adding supplement:', supplementData);
                                        window.selectedSupplements.push(supplementData);
                                    });

                                    // Update the supplements table
                                    window.updateSupplementsTable();
                                    console.log('Updated supplements table with', window.selectedSupplements.length, 'supplements');
                                } else {
                                    console.warn('No supplements found in response:', response);
                                }
                            } else {
                                console.error('Error in response:', response.message);
                            }
                        } catch (error) {
                            console.error('Error processing supplements data:', error);
                            console.error('Response that caused error:', response);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching supplements:', error);
                        console.error('Status:', status);
                        console.error('Response:', xhr.responseText);
                    }
                });
            };

            // Load supplements from the database when the page loads
            loadSupplements();
        });
    </script>

    <script>
        $(document).ready(function () {
            // Initialize array to store supplements
            window.selectedSupplements = [];

            // Add supplement button click handler
            $('#addSupplementBtn').on('click', function () {
                const supplementId = $('#supplementSelect').val();
                if (!supplementId) {
                    alert('Please select a supplement first');
                    return;
                }

                // Check if supplement already exists
                const existingSupplement = window.selectedSupplements.find(s => s.supplement_id === supplementId);
                if (existingSupplement) {
                    alert('This supplement is already added to the list');
                    return;
                }

                // Get selected supplement info
                const supplementName = $('#supplementSelect option:selected').text();
                const quantity = $('#quantitySelect').val();
                const power = $('#powerSelect').val();
                const brand = $('#brandSelect').val();
                const type = $('#typeSelect').val();

                // Get selected dosages
                const selectedDosages = [];
                $('input[name="dosage-1[]"]:checked').each(function () {
                    selectedDosages.push($(this).val());
                });

                // Prepare supplement data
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

                console.log('Adding supplement:', supplementData);

                // Add to supplements array
                window.selectedSupplements.push(supplementData);

                // Update table
                updateSupplementsTable();

                // Clear form
                $('#supplementSelect').val('');
                $('#quantitySelect').val(1);
                $('#powerSelect').val('');
                $('#brandSelect').val('');
                $('#typeSelect').val('');
                $('input[name="dosage-1[]"]').prop('checked', false);
            });

            // Function to update supplements table
            function updateSupplementsTable() {
                const supplementTable = $('#supplementTable');
                supplementTable.empty();

                if (!window.selectedSupplements || window.selectedSupplements.length === 0) {
                    console.log('No supplements to display');
                    return;
                }

                console.log('Updating supplements table with', window.selectedSupplements.length, 'supplements');

                window.selectedSupplements.forEach(function (supplement, index) {
                    const dosageText = Array.isArray(supplement.dosage) ? supplement.dosage.join(', ') : supplement.dosage;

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


                    // Add remove button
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

                console.log('Supplements table updated successfully');
            }

            // Make updateSupplementsTable available globally
            window.updateSupplementsTable = updateSupplementsTable;

            // Add change event for supplement selection
            $("#supplementSelect").on("change", function () {
                const supplementId = $(this).val();
                console.log('Supplement selected:', supplementId);

                if (supplementId) {
                    // Fetch supplement details
                    $.ajax({
                        url: 'fetch-supplement-data.php',
                        type: 'GET',
                        data: { id: supplementId },
                        dataType: 'json',
                        success: function (data) {
                            console.log('Received supplement data:', data);
                            if (data) {
                                // Store link and composition as data attributes
                                $('#supplementSelect').data('link', data.link || '');
                                $('#supplementSelect').data('composition', data.composition || '');

                                // Calculate base power for later use with quantity changes
                                if (data.power) {
                                    const match = data.power.match(/(\d+(\.\d+)?)/);
                                    if (match) {
                                        const basePowerVal = parseFloat(match[1]);
                                        const quantity = parseInt(data.quantity) || 1;
                                        $('#supplementSelect').data('base-power', basePowerVal / quantity);
                                        console.log('Stored base power:', basePowerVal / quantity);
                                    }
                                }

                                // Populate form fields
                                $('#quantitySelect').val(data.quantity || 1);
                                $('#powerSelect').val(data.power || '');
                                $('#brandSelect').val(data.brand || '');
                                $('#typeSelect').val(data.type || '');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching supplement details:', error);
                        }
                    });
                } else {
                    // Clear fields if no supplement selected
                    $('#quantitySelect').val(1);
                    $('#powerSelect').val('');
                    $('#brandSelect').val('');
                    $('#typeSelect').val('');
                    $('input[name="dosage-1[]"]').prop('checked', false);
                }
            });

            // Handle quantity change to update power field
            $("#quantitySelect").on("change", function () {
                const supplementSelect = $('#supplementSelect');
                const quantity = parseInt($(this).val()) || 1;
                const powerSelect = $('#powerSelect');

                console.log('Quantity changed to:', quantity);

                if (supplementSelect.val()) {
                    const powerVal = powerSelect.val();
                    if (powerVal) {
                        // Improved regex to handle "X Capsule" format
                        const match = powerVal.match(/(\d+)(\s*.*)?/);
                        if (match) {
                            // Get the current quantity to calculate base power
                            const currentQuantity = quantity;
                            // Extract just the numeric value
                            const currentPower = parseFloat(match[1]);
                            // Get the unit part (including "Capsule")
                            const unit = match[2] || '';

                            // Find the singular base power per capsule
                            let basePower;
                            if (supplementSelect.data('base-power')) {
                                basePower = supplementSelect.data('base-power');
                                console.log('Using stored base power:', basePower);
                            } else {
                                // Calculate and store base power if not already stored
                                basePower = currentPower / currentQuantity;
                                supplementSelect.data('base-power', basePower);
                                console.log('Calculated and stored base power:', basePower);
                            }

                            // Calculate new power based on quantity
                            const newPower = Math.round(basePower * quantity) + unit;
                            console.log('Setting new power:', newPower);
                            powerSelect.val(newPower);
                        }
                    }
                }
            });
        });
    </script>

</body>

</html>