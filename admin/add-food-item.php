<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
    exit();
}

// Initialize variables to store form data in case of error
$formData = [
    'food-name' => '',
    'food-quantity' => '',
    'supplement-power-unit' => 'Unit',
    'food-protein' => '',
    'food-fat' => '',
    'food-carbs' => '',
    'food-fiber' => '',
    'food-calories' => '',
    'food-note' => '',
    'food-link' => ''
];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add-food-item'])) {
    // Retrieve and sanitize input data
    $foodName = mysqli_real_escape_string($link, $_POST['food-name']);
    $foodQuantity = intval($_POST['food-quantity']);
    $foodUnit = mysqli_real_escape_string($link, $_POST['supplement-power-unit']);
    $foodProtein = floatval($_POST['food-protein']);
    $foodFat = floatval($_POST['food-fat']);
    $foodCarbs = floatval($_POST['food-carbs']);
    $foodFiber = floatval($_POST['food-fiber']);
    $foodCalories = floatval($_POST['food-calories']);
    $foodNote = mysqli_real_escape_string($link, $_POST['food-note']);
    $foodLink = mysqli_real_escape_string($link, $_POST['food-link']);

    // ✅ Calculate Net Carbs (Don't trust the client)
    $foodNetCarbs = $foodCarbs - $foodFiber;

    // Save form data in case we need to return to the form
    $formData = [
        'food-name' => $foodName,
        'food-quantity' => $foodQuantity,
        'supplement-power-unit' => $foodUnit,
        'food-protein' => $foodProtein,
        'food-fat' => $foodFat,
        'food-carbs' => $foodCarbs,
        'food-fiber' => $foodFiber,
        'food-calories' => $foodCalories,
        'food-note' => $_POST['food-note'],
        'food-link' => $foodLink
    ];

    // Check if food item with exact same name already exists
    $checkSql = "SELECT * FROM food_items WHERE foodName = ?";
    $stmt = mysqli_prepare($link, $checkSql);
    mysqli_stmt_bind_param($stmt, "s", $foodName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Food item already exists - trigger alert and keep form data
        $alertScript = '<script>
            document.addEventListener("DOMContentLoaded", function() {
                alert("A food item with the name \"' . $foodName . '\" already exists in the database.");

                if (typeof tinymce !== "undefined") {
                    tinymce.get("food-note").setContent(' . json_encode($formData['food-note']) . ');
                }
            });
        </script>';
        echo $alertScript;
    } else {
        // ✅ Insert data into food_items including Net Carbs
       $insertSql = "INSERT INTO food_items 
    (foodName, foodQuantity, foodUnit, foodProtein, foodFat, foodCarbs, foodFiber, foodNetCarbs, foodCalories, foodLink, foodNote) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insertStmt = mysqli_prepare($link, $insertSql);

if (!$insertStmt) {
    die("Prepare failed: " . mysqli_error($link));
}

mysqli_stmt_bind_param(
    $insertStmt,
    "sisddddddss",
    $foodName,
    $foodQuantity,
    $foodUnit,
    $foodProtein,
    $foodFat,
    $foodCarbs,
    $foodFiber,
    $foodNetCarbs,
    $foodCalories,
    $foodLink,
    $foodNote
);

if (mysqli_stmt_execute($insertStmt)) {
    echo '<script>alert("Food item added successfully!"); window.location.href="./view-all-food-items.php";</script>';
    exit();
} else {
    $errorMessage = "Error: " . mysqli_error($link);
    echo "<script>alert('$errorMessage');</script>";
}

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
                                <h2 class="my-4 text-center text-black">Add Food Record</h2>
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
                                    placeholder="Enter Food Name" required
                                    value="<?php echo htmlspecialchars($formData['food-name']); ?>">
                            </div>

                            <!-- Food Quantity -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-quantity" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Quantity</b></label>
                                <div class="d-flex align-items-center">
                                    <input type="number" class="form-control rounded-pill" id="food-quantity"
                                        name="food-quantity" placeholder="Enter Quantity in grams" required
                                        value="<?php echo htmlspecialchars($formData['food-quantity']); ?>">
                                    <select class="form-select w-auto ms-2 rounded-pill" id="supplement-power-unit"
                                        name="supplement-power-unit" required>
                                        <option value="Unit" <?php echo ($formData['supplement-power-unit'] == 'Unit') ? 'selected' : ''; ?>>Unit</option>
                                        <option value="gms" <?php echo ($formData['supplement-power-unit'] == 'gms') ? 'selected' : ''; ?>>gms</option>
                                        <option value="oz" <?php echo ($formData['supplement-power-unit'] == 'oz') ? 'selected' : ''; ?>>oz</option>
                                        <option value="pc" <?php echo ($formData['supplement-power-unit'] == 'pc') ? 'selected' : ''; ?>>pc</option>
                                        <option value="ml" <?php echo ($formData['supplement-power-unit'] == 'ml') ? 'selected' : ''; ?>>ml</option>
                                        <option value="litre" <?php echo ($formData['supplement-power-unit'] == 'litre') ? 'selected' : ''; ?>>litre</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Protein -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-protein" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Protein (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-protein"
                                    name="food-protein" placeholder="Enter Protein Content" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-protein']); ?>">
                            </div>

                            <!-- Fat -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-fat" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Fat
                                        (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-fat" name="food-fat"
                                    placeholder="Enter Fat Content" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-fat']); ?>">
                            </div>

                            <!-- Carbs -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-carbs" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Total Carbs (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-carbs" name="food-carbs"
                                    placeholder="Enter Carbs Content" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-carbs']); ?>">
                            </div>

                            <!-- Fiber -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-fiber" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Fiber (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-fiber" name="food-fiber"
                                    placeholder="Enter Fiber Content" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-fiber']); ?>">
                            </div>

                            <!-- Net Carbs (Auto-calculated) -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="net-carbs" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Net
                                        Carbs (g)</b></label>
                                <input type="number" class="form-control rounded-pill" id="net-carbs" name="net-carbs"
                                    placeholder="Net Carbs (Carbs - Fiber)" readonly>
                            </div>

                            <!-- Calories -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-calories" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Calories</b></label>
                                <input type="number" class="form-control rounded-pill" id="food-calories"
                                    name="food-calories" placeholder="Enter Calories" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-calories']); ?>">
                            </div>

                            <!-- Calories -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="food-link" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Link</b></label>
                                <input type="text" class="form-control rounded-pill" id="food-link" name="food-link"
                                    placeholder="Enter Link" required step="any"
                                    value="<?php echo htmlspecialchars($formData['food-link']); ?>">
                            </div>

                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="food-note" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Note</b></label>
                                <textarea name="food-note"
                                    id="food-note"><?php echo htmlspecialchars($formData['food-note']); ?></textarea>
                            </div>

                            <div style="text-align:center" class="form-inputs">
                                <button type="submit" name="add-food-item" class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">Add Food
                                    Item</button>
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
        document.addEventListener('DOMContentLoaded', function () {
            const carbsInput = document.getElementById('food-carbs');
            const fiberInput = document.getElementById('food-fiber');
            const netCarbsInput = document.getElementById('net-carbs');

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


    <!-- Place the alert script if needed -->
    <?php if (isset($alertScript))
        echo $alertScript; ?>

</body>

</html>