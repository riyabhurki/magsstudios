<?php
require_once "./db-creds.php";
session_start();

if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
    exit();
}

$planID = $_COOKIE['d_view_plan_id'] ?? null;
$source = $_COOKIE['d_view_plan_source'] ?? 'diet_plans';
$traineeID = $_COOKIE['d_view_trainee_id'] ?? null;


// Validate source
if (!$planID || !in_array($source, ['diet_plans', 'diet_plans_method2'])) {
    die("Invalid request. Missing or invalid plan ID or source.");
}

// Determine which supplements table to use based on source
$suppTable = ($source === 'diet_plans') ? 'trainee_supplements' : 'trainee_supplements_method2';

// Fetch plan data with prepared statement for security
$stmt = mysqli_prepare($link, "SELECT * FROM `$source` WHERE planID = ?");
mysqli_stmt_bind_param($stmt, "i", $planID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$plan = mysqli_fetch_assoc($result);

// Fetch trainee data
$trainee = null;

if ($traineeID) {
    $stmtTrainee = mysqli_prepare($link, "SELECT traineeDailyCalorieRecommendation,traineeProteinQuantity,traineeFatQuantity,traineeCarbsQuantity  FROM trainee WHERE traineeID = ?");
    mysqli_stmt_bind_param($stmtTrainee, "i", $traineeID);
    mysqli_stmt_execute($stmtTrainee);
    $resultTrainee = mysqli_stmt_get_result($stmtTrainee);
    $trainee = mysqli_fetch_assoc($resultTrainee);

}


if (!$plan) {
    die("Nutrition Plan not found.");
}

// Function to calculate scaled macros
function calculateMacros($food, $quantity)
{
    $unitQty = floatval($food['foodQuantity']) ?: 1;
    $scale = $quantity / $unitQty;

    return [
        'protein' => round($scale * $food['foodProtein'], 2),
        'fat' => round($scale * $food['foodFat'], 2),
        'carbs' => round($scale * $food['foodCarbs'], 2),
        'calories' => round($scale * $food['foodCalories'], 2)
    ];
}

// Format number with 2 decimal places and remove trailing zeros
function formatNumber($number)
{
    return rtrim(rtrim(number_format($number, 2, '.', ','), '0'), '.');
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
                                <h2 class="mt-4 text-center text-black">Individual Trainee Report</h2>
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
                    <div class='col-md-1'></div>
                    <div class="col-md-10 p-0">
                        <div style="background-color:white;border-radius: 25px; padding: 30px 40px;">
                            <?php if ($plan): ?>
                                <h4 class="">Name: <?= htmlspecialchars($plan['traineeName']) ?>
                                </h4>
                                <p class="text-muted mb-2">
                                    <?= date('F j, Y', strtotime($plan['planDate'])) ?>
                                </p>
                                <br>
                                <?php if (isset($plan['currentWeight']) && isset($plan['idealWeight'])): ?>
                                    <!-- Weight Information (Always Visible) -->
                                    <h4 class="border-bottom pb-2 mb-2">Weight Information</h4>

                                    <h5>Current Weight: <?= formatNumber($plan['currentWeight']) ?> kg</h5>
                                    <h5>Ideal Weight: <?= formatNumber($plan['idealWeight']) ?> kg</h5>
                                <?php endif; ?>
                                <br>
                                <?php if (!empty($plan['planRequirement'])): ?>

                                    <h4 class="mb-0">Plan Requirements</h4>
                                    <p><?= nl2br(htmlspecialchars($plan['planRequirement'])) ?></p>

                                <?php endif; ?>
                                <br>
                                <h4 class="border-bottom pb-2 mb-2">
                                    Required Macronutrients
                                </h4>

                                <?php if ($trainee): ?>
                                    <h5 class="mb-2">
                                        Calories: <?= formatNumber($trainee['traineeDailyCalorieRecommendation'] ?? 0) ?>
                                        <small>kcal</small>
                                    </h5>
                                    <h5 class="mb-2">
                                        Protein: <?= formatNumber($trainee['traineeProteinQuantity'] ?? 0) ?>
                                        <small>g</small>
                                    </h5>
                                    <h5 class="mb-2">
                                        Fat: <?= formatNumber($trainee['traineeFatQuantity'] ?? 0) ?>
                                        <small>g</small>
                                    </h5>
                                    <h5 class="mb-2">
                                        Carbs: <?= formatNumber($trainee['traineeCarbsQuantity'] ?? 0) ?>
                                        <small>g</small>
                                    </h5>
                                <?php else: ?>
                                    <div class="text-danger">Trainee data not found.</div>
                                <?php endif; ?>

                                <br>






                                <!-- Foods Section -->
                                <h4 class="border-bottom pb-2 mb-2 mt-4">
                                    Food Items
                                </h4>

                                <?php
                                $foodIDs = explode(',', $plan['foodIDs']);
                                $foodQuantities = explode(',', $plan['foodQuantities']);


                                // Check if both values are arrays before proceeding
                                if (is_array($foodIDs) && is_array($foodQuantities) && !empty($foodIDs)):
                                    // Create placeholders for prepared statement
                                    $placeholders = implode(',', array_fill(0, count($foodIDs), '?'));

                                    // Prepare the statement
                                    $stmt = mysqli_prepare($link, "SELECT * FROM food_items WHERE foodItemID IN ($placeholders)");

                                    // Bind parameters
                                    $types = str_repeat('i', count($foodIDs));
                                    mysqli_stmt_bind_param($stmt, $types, ...$foodIDs);

                                    // Execute and get result
                                    mysqli_stmt_execute($stmt);
                                    $foodResult = mysqli_stmt_get_result($stmt);

                                    // Map by ID for easy lookup
                                    $foodMap = [];
                                    while ($row = mysqli_fetch_assoc($foodResult)) {
                                        $foodMap[$row['foodItemID']] = $row;
                                    }
                                    ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover food-table">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Food Name</th>
                                                    <th>Quantity</th>
                                                    <th>Unit</th>
                                                    <th>Protein (g)</th>
                                                    <th>Fat (g)</th>
                                                    <th>Carbs (g)</th>
                                                    <th>Calories (kcal)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $totalProtein = 0;
                                                $totalFat = 0;
                                                $totalCarbs = 0;
                                                $totalCals = 0;

                                                foreach ($foodIDs as $index => $foodID):
                                                    $qty = $foodQuantities[$index] ?? 0;
                                                    $food = $foodMap[$foodID] ?? null;

                                                    if ($food):
                                                        $macros = calculateMacros($food, $qty);
                                                        $totalProtein += $macros['protein'];
                                                        $totalFat += $macros['fat'];
                                                        $totalCarbs += $macros['carbs'];
                                                        $totalCals += $macros['calories'];
                                                        ?>
                                                        <tr>
                                                            <td><?= $index + 1 ?></td>
                                                            <td><?= htmlspecialchars($food['foodName']) ?></td>
                                                            <td><?= formatNumber($qty) ?></td>
                                                            <td><?= htmlspecialchars($food['foodUnit'] ?? 'g') ?></td>
                                                            <td><?= formatNumber($macros['protein']) ?></td>
                                                            <td><?= formatNumber($macros['fat']) ?></td>
                                                            <td><?= formatNumber($macros['carbs']) ?></td>
                                                            <td><?= formatNumber($macros['calories']) ?></td>
                                                        </tr>
                                                    <?php endif; endforeach; ?>
                                            </tbody>
                                            <tfoot class="table-light fw-bold">
                                                <tr>
                                                    <td colspan="4" class="text-end">Total:</td>
                                                    <td><?= formatNumber($totalProtein) ?></td>
                                                    <td><?= formatNumber($totalFat) ?></td>
                                                    <td><?= formatNumber($totalCarbs) ?></td>
                                                    <td><?= formatNumber($totalCals) ?></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        No food items found in this Nutrition Plan.
                                    </div>
                                <?php endif; ?>


                                <!-- Supplements Section -->
                                <h4 class="border-bottom pb-2 mb-2 mt-4">
                                    Suppplements
                                </h4>

                                <?php
                                // Fetch supplement data with prepared statement
                                $stmt = mysqli_prepare($link, "SELECT * FROM `$suppTable` WHERE plan_ID = ?");
                                mysqli_stmt_bind_param($stmt, "i", $planID);
                                mysqli_stmt_execute($stmt);
                                $suppResult = mysqli_stmt_get_result($stmt);

                                if (mysqli_num_rows($suppResult) > 0):
                                    ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover supplement-table">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Supplement Name</th>
                                                    <th>Quantity</th>
                                                    <th>Power</th>
                                                    <th>Brand</th>
                                                    <th>Dosage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                while ($supp = mysqli_fetch_assoc($suppResult)):
                                                    // Parse JSON fields if they exist
                                                    $suppNames = json_decode($supp['supplement_names'] ?? $supp['supplementName'] ?? '[]', true);
                                                    $quantities = json_decode($supp['quantities'] ?? $supp['supplementQuantity'] ?? '[]', true);
                                                    $powers = json_decode($supp['powers'] ?? $supp['supplementPower'] ?? '[]', true);
                                                    $brands = json_decode($supp['brands'] ?? $supp['supplementBrand'] ?? '[]', true);
                                                    $dosages = json_decode($supp['dosages'] ?? $supp['supplementDosage'] ?? '[]', true);

                                                    // If any of these are strings instead of arrays (happens when not properly JSON encoded)
                                                    if (!is_array($suppNames))
                                                        $suppNames = [$supp['supplement_names'] ?? $supp['supplementName'] ?? ''];
                                                    if (!is_array($quantities))
                                                        $quantities = [$supp['quantities'] ?? $supp['supplementQuantity'] ?? ''];
                                                    if (!is_array($powers))
                                                        $powers = [$supp['powers'] ?? $supp['supplementPower'] ?? ''];
                                                    if (!is_array($brands))
                                                        $brands = [$supp['brands'] ?? $supp['supplementBrand'] ?? ''];
                                                    if (!is_array($dosages))
                                                        $dosages = [$supp['dosages'] ?? $supp['supplementDosage'] ?? ''];

                                                    // Count how many supplements we have (use the first array that's not empty)
                                                    $count = count($suppNames) ?: count($quantities) ?: count($powers) ?: count($brands) ?: count($dosages) ?: 0;

                                                    // Display supplements
                                                    for ($j = 0; $j < $count; $j++):
                                                        ?>
                                                        <tr>
                                                            <td><?= $i++ ?></td>
                                                            <td><?= htmlspecialchars($suppNames[$j] ?? '') ?></td>
                                                            <td><?= htmlspecialchars($quantities[$j] ?? '') ?></td>
                                                            <td><?= htmlspecialchars($powers[$j] ?? '') ?></td>
                                                            <td><?= htmlspecialchars($brands[$j] ?? '') ?></td>
                                                            <td><?= htmlspecialchars(is_array($dosages[$j] ?? '') ? implode(', ', $dosages[$j]) : ($dosages[$j] ?? '')) ?>
                                                            </td>

                                                        </tr>
                                                        <?php
                                                    endfor;
                                                endwhile;
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        No supplements found in this Nutrition Plan.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- <h5><i class="fas fa-info-circle me-2"></i>Additional Information</h5>
<p class="mb-0">
This Nutrition Plan was created on:
<strong><?= date('F j, Y \a\t g:i A', strtotime($plan['createdAt'])) ?></strong>
</p> -->

                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            No plan found with the given ID.
                        </div>

                    <?php endif; ?>
                </div>

            </div>
            <div class='col-md-1'></div>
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

</body>

</html>