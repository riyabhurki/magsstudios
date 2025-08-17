<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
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
                            method=' POST'>

                            <!-- Trainee ID -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="traineeID" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Enter Trainee ID</b></label>
                                <div class="d-flex">
                                    <input type="number" class="form-control w-75 rounded-pill me-2" id="traineeID"
                                        placeholder="Enter Trainee ID" required>
                                    <button type="button" onclick="fetchTraineeDetails()"
                                        class="btn w-25 rounded-pill text-white"
                                        style="background-color: #14153c;">Fetch</button>
                                </div>
                            </div>

                            <div style="background-color:white;border-radius: 25px" class="px-3">

                                <!-- Trainee Details -->
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Trainee Details</b></h3>

                                <p class="fs-4">Name: <span id="traineeName"></span></p>
                                <p class="fs-4">Height: <span id="traineeHeight">0</span> cm</p>
                                <p class="fs-4">Gender: <span id="traineeGender"></span></p>
                                <p class="fs-4">Current Weight: <span id="traineeWeight">0</span> kg</p>
                                <p class="fs-4">Plan Requirement: <span id="traineePlanRequirement"></span></p>
                                <p class="fs-4">Ideal Weight: <span id="traineeIdealWeight">0</span> kg</p>


                                <!-- ADDED: Trainee Plan Requirement Section -->
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Trainee Plan Calculation</b>
                                </h3>
                                <div class="row">

                                    <!-- Trainee Calorie Recommendation -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-calorie-recommendation" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Calorie
                                                Recommendation</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-calorie-recommendation" name="trainee-calorie-recommendation"
                                            placeholder="Enter Calorie Recommendation">
                                    </div>

                                    <!-- Trainee Daily Protein Intake -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-daily-protein-intake" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Daily Protein Intake
                                                %</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-daily-protein-intake" name="trainee-daily-protein-intake"
                                            placeholder="Enter Daily Protein Intake">
                                    </div>

                                    <!-- Trainee Daily Fat Intake -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-daily-fat-intake" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Daily Fat Intake
                                                %</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-daily-fat-intake" name="trainee-daily-fat-intake"
                                            placeholder="Enter Daily Fat Intake">
                                    </div>

                                    <!-- Trainee Daily Carbs Intake -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-daily-carbs-intake" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Daily Carbs Intake
                                                %</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-daily-carbs-intake" name="trainee-daily-carbs-intake"
                                            placeholder="Enter Daily Carbs Intake">
                                    </div>

                                    <!-- Trainee Protein Calories -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-protein-calories" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Protein
                                                Calories</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-protein-calories" name="trainee-protein-calories"
                                            placeholder="Enter Protein Calories">
                                    </div>

                                    <!-- Trainee Fat Calories -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-fat-calories" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Fat Calories</b></label>
                                        <input type="number" class="form-control rounded-pill" id="trainee-fat-calories"
                                            name="trainee-fat-calories" placeholder="Enter Fat Calories">
                                    </div>

                                    <!-- Trainee Carbs Calories -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-carbs-calories" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Carbs
                                                Calories</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-carbs-calories" name="trainee-carbs-calories"
                                            placeholder="Enter Carbs Calories">
                                    </div>

                                    <!-- Trainee Protein Quantity -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-protein-quantity" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Protein Quantity
                                                (g)</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-protein-quantity" name="trainee-protein-quantity"
                                            placeholder="Enter Protein Quantity">
                                    </div>

                                    <!-- Trainee Fat Quantity -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-fat-quantity" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Fat Quantity
                                                (g)</b></label>
                                        <input type="number" class="form-control rounded-pill" id="trainee-fat-quantity"
                                            name="trainee-fat-quantity" placeholder="Enter Fat Quantity">
                                    </div>

                                    <!-- Trainee Carbs Quantity -->
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="trainee-carbs-quantity" class="form-label"
                                            style="color:#3c3c3c; font-size:medium"><b>Trainee Carbs Quantity
                                                (g)</b></label>
                                        <input type="number" class="form-control rounded-pill"
                                            id="trainee-carbs-quantity" name="trainee-carbs-quantity"
                                            placeholder="Enter Carbs Quantity">
                                    </div>
                                </div>




                                <!-- Calculated Nutrients -->
                                <br>
                                <h3 class="mt-3" style="color:#3c3c3c; font-size:large"><b>Nutrients based on diet
                                        selection</b></h3>
                                <br>

                                <p class="fs-4">Calories: <span id="calculatedCalories">0</span> kcal <span
                                        id="calorieDiff"></span></p>
                                <div class="progress mb-3" style="height: 20px;">
                                    <div id="calorieProgress" class="progress-bar" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>

                                <p class="fs-4">Macros (g):
                                    Protein: <span id="calculatedProtein">0</span> <span id="proteinDiff"></span> |
                                    Fat: <span id="calculatedFat">0</span> <span id="fatDiff"></span> |
                                    Carbs: <span id="calculatedCarbs">0</span> <span id="carbsDiff"></span>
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
                                    <table class="table table-bordered text-center">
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
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p>Protein: <span id="selectedProteinGrams">0</span>g / <span
                                                        id="targetProteinGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedProteinProgress" class="progress-bar bg-success"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Fat: <span id="selectedFatGrams">0</span>g / <span
                                                        id="targetFatGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedFatProgress" class="progress-bar bg-warning"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Carbs: <span id="selectedCarbsGrams">0</span>g / <span
                                                        id="targetCarbsGrams">0</span>g</p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedCarbsProgress" class="progress-bar bg-info"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <p>Calories: <span id="selectedTotalCalories">0</span> / <span
                                                        id="targetTotalCalories">0</span></p>
                                                <div class="progress" style="height: 15px;">
                                                    <div id="selectedCaloriesProgress" class="progress-bar"
                                                        role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Suggest Additional Supplements</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="supplements-container">
                                            <!-- First supplement form -->
                                            <div id="supplement-form">
                                                <div id="supplement-form-1" class="supplement-form row mb-4">
                                                    <!-- Supplement Selection -->
                                                    <div class="col-md-4 mb-3">
                                                        <label for="supplementSelect" class="form-label"><b>Select
                                                                Supplement</b></label>
                                                        <select id="supplementSelect"
                                                            class="form-control rounded-pill supplement-select"
                                                            data-form-index="1" required>
                                                            <option value="">Select Supplement</option>
                                                            <!-- Options will be loaded via AJAX -->
                                                        </select>
                                                    </div>

                                                    <!-- Quantity Selection -->
                                                    <div class="col-md-2 mb-3">
                                                        <label for="quantitySelect"
                                                            class="form-label"><b>Quantity</b></label>
                                                        <input type="text" id="quantitySelect"
                                                            class="form-control rounded-pill quantity-select"
                                                            data-form-index="1" min="1" value="1" required>
                                                    </div>

                                                    <!-- Power Selection -->
                                                    <div class="col-md-2 mb-3">
                                                        <label for="powerSelect" class="form-label"><b>Power</b></label>
                                                        <input type="text" id="powerSelect"
                                                            class="form-control rounded-pill power-select"
                                                            data-form-index="1">
                                                    </div>

                                                    <!-- Brand Selection (Now a read-only field) -->
                                                    <div class="col-md-2 mb-3">
                                                        <label for="brandSelect" class="form-label"><b>Brand</b></label>
                                                        <input type="text" id="brandSelect"
                                                            class="form-control rounded-pill brand-select"
                                                            data-form-index="1">
                                                    </div>

                                                    <!-- Type Selection (Now a read-only field) -->
                                                    <div class="col-md-2 mb-3">
                                                        <label for="typeSelect" class="form-label"><b>Type</b></label>
                                                        <input type="text" id="typeSelect"
                                                            class="form-control rounded-pill type-select"
                                                            data-form-index="1">
                                                    </div>

                                                    <!-- Dosage Selection  -->
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label"><b>Dosage</b></label>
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
                                                                        id="dosage-before-dinner-1"
                                                                        value="Before Dinner" name="dosage-1[]">
                                                                    <label class="form-check-label"
                                                                        for="dosage-before-dinner-1">Before
                                                                        Dinner</label>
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
                                                </div>
                                            </div>

                                            <!-- Add More Button -->
                                            <div class="col-md-12 mb-3 d-flex" id="supplementBtnContainer">
                                                <button type="button" id="addMoreSupplementBtn"
                                                    class="btn rounded-pill text-white w-50 mx-2"
                                                    style="background-color: #14153c;">
                                                    <i class="mdi mdi-plus"></i> Add More Supplement
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Save Nutrition Plan Button -->
                            <div style="text-align:center" class="form-inputs mt-3">
                                <button type="button" id="saveButton" onclick="saveDietPlan()"
                                    class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">Save Diet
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
        <div class="progress-bar bg-success" role="progressbar" style="width: ${proteinPercentage.toFixed(0)}%" 
             aria-valuenow="${proteinPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${proteinPercentage.toFixed(0)}% Protein
        </div>
        <div class="progress-bar bg-warning" role="progressbar" style="width: ${fatPercentage.toFixed(0)}%" 
             aria-valuenow="${fatPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${fatPercentage.toFixed(0)}% Fat
        </div>
        <div class="progress-bar bg-info" role="progressbar" style="width: ${carbsPercentage.toFixed(0)}%" 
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
            const targetProtein = parseFloat($("#targetProteinGrams").text()) || 0;
            const targetFat = parseFloat($("#targetFatGrams").text()) || 0;
            const targetCarbs = parseFloat($("#targetCarbsGrams").text()) || 0;
            const targetCalories = parseFloat($("#targetTotalCalories").text()) || 0;

            // Get selected values - ensure these are treated as numbers
            const selectedProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const selectedFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const selectedCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;
            const selectedCalories = parseFloat($("#selectedTotalCalories").text()) || 0;

            // Calculate percentages (capped at 100%)
            const proteinPercent = Math.min(100, targetProtein > 0 ? (selectedProtein / targetProtein * 100) : 0);
            const fatPercent = Math.min(100, targetFat > 0 ? (selectedFat / targetFat * 100) : 0);
            const carbsPercent = Math.min(100, targetCarbs > 0 ? (selectedCarbs / targetCarbs * 100) : 0);
            const caloriesPercent = Math.min(100, targetCalories > 0 ? (selectedCalories / targetCalories * 100) : 0);

            // Update progress bars for macronutrients
            $("#selectedProteinProgress").css("width", proteinPercent + "%");
            $("#selectedFatProgress").css("width", fatPercent + "%");
            $("#selectedCarbsProgress").css("width", carbsPercent + "%");

            // Update main nutrient progress bars if they exist
            $("#proteinProgress").css("width", proteinPercent + "%").attr("aria-valuenow", proteinPercent);
            $("#fatProgress").css("width", fatPercent + "%").attr("aria-valuenow", fatPercent);
            $("#carbsProgress").css("width", carbsPercent + "%").attr("aria-valuenow", carbsPercent);

            // Calorie progress bar with color coding
            $("#selectedCaloriesProgress").css("width", caloriesPercent + "%");

            // Update calorie progress bar with color coding
            updateCalorieProgressWithColor(selectedCalories, targetCalories);

            // Display difference values for each nutrient
            updateNutrientDifferences(selectedProtein, targetProtein, selectedFat, targetFat,
                selectedCarbs, targetCarbs, selectedCalories, targetCalories);
        }

        // Function to update calorie progress bar with color coding
        function updateCalorieProgressWithColor(selectedCalories, targetCalories) {
            if (targetCalories <= 0) return;

            const caloriesPercent = Math.min(100, (selectedCalories / targetCalories * 100));
            const calorieBar = $("#calorieProgress");

            // Set width
            calorieBar.css("width", caloriesPercent + "%").attr("aria-valuenow", caloriesPercent);

            // Set color based on percentage
            if (caloriesPercent < 90) {
                // Under target - yellow
                calorieBar.removeClass("bg-primary bg-success bg-danger").addClass("bg-warning");
            } else if (caloriesPercent >= 90 && caloriesPercent <= 110) {
                // Target met (within 10% range) - green
                calorieBar.removeClass("bg-primary bg-warning bg-danger").addClass("bg-success");
            } else {
                // Over target - red
                calorieBar.removeClass("bg-primary bg-warning bg-success").addClass("bg-danger");
            }

            // Also update the smaller progress bar in the tracking section
            const smallCalorieBar = $("#selectedCaloriesProgress");
            if (caloriesPercent < 90) {
                smallCalorieBar.removeClass("bg-primary bg-success bg-danger").addClass("bg-warning");
            } else if (caloriesPercent >= 90 && caloriesPercent <= 110) {
                smallCalorieBar.removeClass("bg-primary bg-warning bg-danger").addClass("bg-success");
            } else {
                smallCalorieBar.removeClass("bg-primary bg-warning bg-success").addClass("bg-danger");
            }
        }

        // Function to update and display nutrient differences
        function updateNutrientDifferences(selectedProtein, targetProtein, selectedFat, targetFat,
            selectedCarbs, targetCarbs, selectedCalories, targetCalories) {
            // Calculate differences
            const proteinDiff = selectedProtein - targetProtein;
            const fatDiff = selectedFat - targetFat;
            const carbsDiff = selectedCarbs - targetCarbs;
            const calorieDiff = selectedCalories - targetCalories;

            // Display differences with color coding
            if (targetProtein > 0) {
                $("#proteinDiff").html(
                    `<span class="${proteinDiff > 0 ? 'text-success' : 'text-warning'}">
                (${proteinDiff > 0 ? '+' : ''}${proteinDiff.toFixed(1)} g)
            </span>`
                );
            }

            if (targetFat > 0) {
                $("#fatDiff").html(
                    `<span class="${fatDiff > 0 ? 'text-success' : 'text-warning'}">
                (${fatDiff > 0 ? '+' : ''}${fatDiff.toFixed(1)} g)
            </span>`
                );
            }

            if (targetCarbs > 0) {
                $("#carbsDiff").html(
                    `<span class="${carbsDiff > 0 ? 'text-success' : 'text-warning'}">
                (${carbsDiff > 0 ? '+' : ''}${carbsDiff.toFixed(1)} g)
            </span>`
                );
            }

            if (targetCalories > 0) {
                let calorieClass = 'text-warning';
                if (calorieDiff >= -100 && calorieDiff <= 100) {
                    calorieClass = 'text-success';
                } else if (calorieDiff > 100) {
                    calorieClass = 'text-danger';
                }

                $("#calorieDiff").html(
                    `<span class="${calorieClass}">
                (${calorieDiff > 0 ? '+' : ''}${calorieDiff.toFixed(0)} kcal)
            </span>`
                );
            }
        }

        // Update the calorie totals function to call our new progress bar update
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

            // Update progress bars including color coding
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
        <div class="progress-bar bg-success" role="progressbar" style="width: ${proteinPercentage.toFixed(0)}%" 
             aria-valuenow="${proteinPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${proteinPercentage.toFixed(0)}% Protein
        </div>
        <div class="progress-bar bg-warning" role="progressbar" style="width: ${fatPercentage.toFixed(0)}%" 
             aria-valuenow="${fatPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${fatPercentage.toFixed(0)}% Fat
        </div>
        <div class="progress-bar bg-info" role="progressbar" style="width: ${carbsPercentage.toFixed(0)}%" 
             aria-valuenow="${carbsPercentage}" aria-valuemin="0" aria-valuemax="100">
             ${carbsPercentage.toFixed(0)}% Carbs
        </div>
    `);
        }

        // Add this to the updateDietTable function
        function updateDietTable() {
            let tableHTML = "";
            let totalProtein = 0, totalFat = 0, totalCarbs = 0, totalFiber = 0;

            selectedFoods.forEach((food) => {
                tableHTML += `<tr>
        <td>${food.foodItemID}</td>
        <td>${food.foodName}</td>
        <td>${food.quantity}</td>
        <td>${food.scaledProtein}</td>
        <td>${food.scaledFat}</td>
        <td>${food.scaledCarbs}</td>
        <td><button type="button" class="btn w-100 rounded-pill text-white" 
            style="background-color: #14153c;" 
            onclick="removeFoodFromDiet(${food.foodItemID})">Remove</button></td>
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

            if (!traineeID) {
                alert("Please enter a Trainee ID");
                return;
            }

            $.get("fetch-trainee.php?traineeID=" + traineeID, function (data) {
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
                    $("#trainee-calorie-recommendation").val(data.traineeDailyCalorieRecommendation || '');
                    $("#trainee-daily-protein-intake").val(data.traineeDailyProteinIntake || '');
                    $("#trainee-daily-fat-intake").val(data.traineeDailyFatIntake || '');
                    $("#trainee-daily-carbs-intake").val(data.traineeDailyCarbsIntake || '');
                    $("#trainee-protein-calories").val(data.traineeProteinCalories || '');
                    $("#trainee-fat-calories").val(data.traineeFatCalories || '');
                    $("#trainee-carbs-calories").val(data.traineeCarbsCalories || '');
                    $("#trainee-protein-quantity").val(data.traineeProteinQuantity || '');
                    $("#trainee-fat-quantity").val(data.traineeFatQuantity || '');
                    $("#trainee-carbs-quantity").val(data.traineeCarbsQuantity || '');

                    // Update calculated nutrients display
                    updateNutrientCalculations();

                    // Reset the diet table when loading a new trainee
                    selectedFoods = [];
                    updateDietTable();
                }
            });
        }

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
            const targetCalories = parseFloat($("#targetTotalCalories").text()) || 0;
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
                $("#targetProteinGrams").text(proteinGrams.toFixed(0));
                $("#targetFatGrams").text(fatGrams.toFixed(0));
                $("#targetCarbsGrams").text(carbsGrams.toFixed(0));
                $("#targetTotalCalories").text(calories.toFixed(0));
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

            // Calculate scaled values - ensure these are actual numbers
            const scaledProtein = parseFloat((parseFloat(food.foodProtein) * ratio).toFixed(1)) || 0;
            const scaledFat = parseFloat((parseFloat(food.foodFat) * ratio).toFixed(1)) || 0;
            const scaledCarbs = parseFloat((parseFloat(food.foodCarbs) * ratio).toFixed(1)) || 0;
            const scaledFiber = parseFloat((parseFloat(food.foodFiber) * ratio).toFixed(1)) || 0;

            // Calculate calories from macros (protein: 4cal/g, fat: 9cal/g, carbs: 4cal/g)
            const scaledCalories = (scaledProtein * 4) + (scaledFat * 9) + (scaledCarbs * 4);

            // Add to selected foods with scaled nutrients
            selectedFoods.push({
                ...food,
                quantity: quantity,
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
        function removeFoodFromDiet(foodItemID) {
            selectedFoods = selectedFoods.filter(
                (food) => food.foodItemID != foodItemID
            );
            updateDietTable();
        }

        // Update the diet table with selected foods
        function updateDietTable() {
            let tableHTML = "";
            let totalProtein = 0, totalFat = 0, totalCarbs = 0, totalFiber = 0;

            selectedFoods.forEach((food) => {
                tableHTML += `<tr>
            <td>${food.foodItemID}</td>
            <td>${food.foodName}</td>
            <td>${food.quantity}</td>
            <td>${food.scaledProtein}</td>
            <td>${food.scaledFat}</td>
            <td>${food.scaledCarbs}</td>
            <td><button type="button" class="btn w-100 rounded-pill text-white" 
                style="background-color: #14153c;" 
                onclick="removeFoodFromDiet(${food.foodItemID})">Remove</button></td>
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

            // Update progress bars
            updateNutrientProgressBars();
        }

        // Update progress bars for selected foods vs targets
        function updateNutrientProgressBars() {
            // Get target values - ensure these are treated as numbers
            const targetProtein = parseFloat($("#targetProteinGrams").text()) || 0;
            const targetFat = parseFloat($("#targetFatGrams").text()) || 0;
            const targetCarbs = parseFloat($("#targetCarbsGrams").text()) || 0;
            const targetCalories = parseFloat($("#targetTotalCalories").text()) || 0;

            // Get selected values - ensure these are treated as numbers
            const selectedProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const selectedFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const selectedCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;
            const selectedCalories = parseFloat($("#selectedTotalCalories").text()) || 0;

            // Calculate percentages (capped at 100%)
            const proteinPercent = Math.min(100, targetProtein > 0 ? (selectedProtein / targetProtein * 100) : 0);
            const fatPercent = Math.min(100, targetFat > 0 ? (selectedFat / targetFat * 100) : 0);
            const carbsPercent = Math.min(100, targetCarbs > 0 ? (selectedCarbs / targetCarbs * 100) : 0);
            const caloriesPercent = Math.min(100, targetCalories > 0 ? (selectedCalories / targetCalories * 100) : 0);

            // Update progress bars
            $("#selectedProteinProgress").css("width", proteinPercent + "%");
            $("#selectedFatProgress").css("width", fatPercent + "%");
            $("#selectedCarbsProgress").css("width", carbsPercent + "%");
            $("#selectedCaloriesProgress").css("width", caloriesPercent + "%");

            // Also update main nutrient progress bars if they exist
            if ($("#calorieProgress").length) {
                $("#calorieProgress").css("width", caloriesPercent + "%").attr("aria-valuenow", caloriesPercent);
                $("#proteinProgress").css("width", proteinPercent + "%").attr("aria-valuenow", proteinPercent);
                $("#fatProgress").css("width", fatPercent + "%").attr("aria-valuenow", fatPercent);
                $("#carbsProgress").css("width", carbsPercent + "%").attr("aria-valuenow", carbsPercent);
            }
        }

        // Save the Nutrition Plan
        function saveDietPlan() {
            let traineeID = $("#traineeID").val();

            if (!traineeID) {
                alert("Please fetch trainee details first");
                return;
            }

            if (selectedFoods.length === 0) {
                alert("Please add at least one food item to the Nutrition Plan");
                return;
            }

            // Validate macronutrient percentage totals
            const proteinPercentage = parseFloat($("#trainee-daily-protein-intake").val()) || 0;
            const fatPercentage = parseFloat($("#trainee-daily-fat-intake").val()) || 0;
            const carbsPercentage = parseFloat($("#trainee-daily-carbs-intake").val()) || 0;
            const totalPercentage = proteinPercentage + fatPercentage + carbsPercentage;

            if (totalPercentage !== 100) {
                alert("Error: The sum of Daily Protein Intake, Daily Fat Intake, and Daily Carbs Intake must be exactly 100%");
                return;
            }

            // Get form data to save
            const formData = {
                traineeRequirement: $("#trainee-requirement").val(),
                traineeCalorieRecommendation: parseFloat($("#trainee-calorie-recommendation").val()) || 0,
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

            // Get selected food nutrient totals - ensure these are treated as numbers
            const totalProtein = parseFloat($("#selectedProteinGrams").text()) || 0;
            const totalFat = parseFloat($("#selectedFatGrams").text()) || 0;
            const totalCarbs = parseFloat($("#selectedCarbsGrams").text()) || 0;
            const totalCalories = parseFloat($("#selectedTotalCalories").text()) || 0;

            // Prepare data for submission
            const dietPlanData = {
                traineeID: traineeID,
                formData: formData,
                foods: selectedFoods.map(food => ({
                    foodItemID: food.foodItemID,
                    foodName: food.foodName,
                    quantity: food.quantity,
                    protein: food.scaledProtein,
                    fat: food.scaledFat,
                    carbs: food.scaledCarbs
                })),
                nutrition: {
                    totalCalories: totalCalories,
                    totalProtein: totalProtein,
                    totalFat: totalFat,
                    totalCarbs: totalCarbs,
                    requiredCalories: formData.traineeCalorieRecommendation,
                    requiredProtein: formData.traineeProteinQuantity,
                    requiredFat: formData.traineeFatQuantity,
                    requiredCarbs: formData.traineeCarbsQuantity
                }
            };

            // Show saving spinner or message
            $("#saveButton").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
            $("#saveButton").prop('disabled', true);

            // Send to server
            $.ajax({
                url: "save-diet-plan.php",
                type: "POST",
                data: JSON.stringify(dietPlanData),
                contentType: "application/json",
                success: function (response) {
                    try {
                        const result = JSON.parse(response);
                        if (result.success) {
                            // Show success message with nutrient differences
                            let message = "Nutrition Plan saved successfully!\n\n";
                            message += "Nutrient Comparison:\n";
                            message += `Calories: ${result.nutritionData.calorieDifference > 0 ? 'Excess' : 'Deficit'} of ${Math.abs(result.nutritionData.calorieDifference).toFixed(1)} kcal\n`;
                            message += `Protein: ${result.nutritionData.proteinDifference > 0 ? 'Excess' : 'Deficit'} of ${Math.abs(result.nutritionData.proteinDifference).toFixed(1)} g\n`;
                            message += `Fat: ${result.nutritionData.fatDifference > 0 ? 'Excess' : 'Deficit'} of ${Math.abs(result.nutritionData.fatDifference).toFixed(1)} g\n`;
                            message += `Carbs: ${result.nutritionData.carbsDifference > 0 ? 'Excess' : 'Deficit'} of ${Math.abs(result.nutritionData.carbsDifference).toFixed(1)} g`;

                            alert(message);

                            // Clear selections and reset form fields
                            selectedFoods = [];
                            updateDietTable();
                            resetForm();
                        } else {
                            alert("Error: " + (result.message || "Failed to save Nutrition Plan"));
                        }
                    } catch (e) {
                        alert("Error processing response");
                        console.error(e);
                    }

                    // Reset button state
                    $("#saveButton").html('Save Nutrition Plan');
                    $("#saveButton").prop('disabled', false);
                },
                error: function () {
                    alert("Error: Failed to communicate with server");
                    // Reset button state
                    $("#saveButton").html('Save Nutrition Plan');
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
            const requiredCalories = parseFloat($("#targetTotalCalories").text()) || 0;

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
        });

    
// Initialize trainee macronutrient chart modifications
addTraineeMacronutrientChart();
updateFetchTraineeDetails();
updateNutrientCalculationsFunction();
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

</body>

</html>