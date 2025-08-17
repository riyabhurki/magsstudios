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
    'supplement-name' => '',
    'supplement-power' => '',
    'supplement-power-unit' => 'Unit',
    'supplement-quantity' => '',
    'supplement-quantity-unit' => 'Unit',
    'supplement-brand' => '',
    'supplement-type' => '',
    'supplement-link' => '',
    'supplement-composition' => ''
];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add-supplement'])) {
    // Retrieve and sanitize input data
    $supplementName = mysqli_real_escape_string($link, $_POST['supplement-name']);
    $supplementPower = mysqli_real_escape_string($link, $_POST['supplement-power']);
    $supplementPowerUnit = mysqli_real_escape_string($link, $_POST['supplement-power-unit']);
    $supplementQuantity = mysqli_real_escape_string($link, $_POST['supplement-quantity']);
    $supplementQuantityUnit = mysqli_real_escape_string($link, $_POST['supplement-quantity-unit']);
    $supplementBrand = mysqli_real_escape_string($link, $_POST['supplement-brand']);
    $supplementType = mysqli_real_escape_string($link, $_POST['supplement-type']);
    $supplementLink = isset($_POST['supplement-link']) && trim($_POST['supplement-link']) !== ''
    ? mysqli_real_escape_string($link, $_POST['supplement-link'])
    : 'NA';

    $supplementComposition = mysqli_real_escape_string($link, $_POST['supplement-composition']);

    // Save form data in case we need to return to the form
    $formData = [
        'supplement-name' => $supplementName,
        'supplement-power' => $supplementPower,
        'supplement-power-unit' => $supplementPowerUnit,
        'supplement-quantity' => $supplementQuantity,
        'supplement-quantity-unit' => $supplementQuantityUnit,
        'supplement-brand' => $supplementBrand,
        'supplement-type' => $supplementType,
        'supplement-link' => $supplementLink,
        'supplement-composition' => $_POST['supplement-composition'] // Preserve the raw composition for textarea
    ];

    // Check if supplement with exact same name already exists
    $checkSql = "SELECT * FROM supplements WHERE supplementName = ?";
    $stmt = mysqli_prepare($link, $checkSql);
    mysqli_stmt_bind_param($stmt, "s", $supplementName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Supplement already exists - Store the alert script to run after page load
        $alertScript = '<script>
            document.addEventListener("DOMContentLoaded", function() {
                alert("A supplement with the name \"' . $supplementName . '\" already exists in the database.");
                
                // Initialize TinyMCE after the alert
                if (typeof tinymce !== "undefined") {
                    tinymce.get("supplement-composition").setContent(' . json_encode($formData['supplement-composition']) . ');
                }
            });
        </script>';
    } else {
        // Concatenate values with their respective units
        $fullSupplementPower = $supplementPower . " " . $supplementPowerUnit;
        $fullSupplementQuantity = $supplementQuantity . " " . $supplementQuantityUnit;

        // Insert data into the supplements table
        $insertSql = "INSERT INTO supplements (supplementName, supplementPower, supplementQuantity, supplementBrand, supplementType, supplementLink, supplementComposition) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($link, $insertSql);
        mysqli_stmt_bind_param($stmt, "sssssss", $supplementName, $fullSupplementPower, $fullSupplementQuantity, $supplementBrand, $supplementType, $supplementLink, $supplementComposition);

        if (mysqli_stmt_execute($stmt)) {
            echo '<script>alert("Supplement added successfully!"); window.location.href="./view-all-supplements.php";</script>';
            exit();
        } else {
            echo "<script>alert('Error: " . mysqli_error($link) . "'); window.history.back();</script>";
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
                                <h2 class="my-4 text-center text-black">Add Supplement</h2>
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

                            <!-- Supplement Name -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-name" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Name</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-name"
                                    name="supplement-name" placeholder="Enter Supplement Name" required
                                    value="<?php echo htmlspecialchars($formData['supplement-name']); ?>">
                            </div>

                            <!-- Brand -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-brand" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Brand</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-brand"
                                    name="supplement-brand" placeholder="Enter Supplement Brand" required
                                    value="<?php echo htmlspecialchars($formData['supplement-brand']); ?>">
                            </div>

                            <!-- Type -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-type" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Type</b></label>
                                <select name="supplement-type" class="form-select rounded-pill" id="supplement-type"
                                    required>
                                    <option value="">Select Type</option>
                                    <option value="Supplements" <?php echo ($formData['supplement-type'] == 'Supplements') ? 'selected' : ''; ?>>Supplements</option>
                                    <option value="Performance" <?php echo ($formData['supplement-type'] == 'Performance') ? 'selected' : ''; ?>>Performance</option>
                                    <option value="Nootropics" <?php echo ($formData['supplement-type'] == 'Nootropics') ? 'selected' : ''; ?>>Nootropics</option>
                                    <option value="Herbs" <?php echo ($formData['supplement-type'] == 'Herbs') ? 'selected' : ''; ?>>Herbs</option>
                                    <option value="Sleep" <?php echo ($formData['supplement-type'] == 'Sleep') ? 'selected' : ''; ?>>Sleep</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-link" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Link</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-link"
                                    name="supplement-link" placeholder="Enter Supplement Link" 
                                    value="<?php echo htmlspecialchars($formData['supplement-link']); ?>">
                            </div>

                            <!-- Power + Unit Dropdown -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-power" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Power</b></label>
                                <div class="d-flex align-items-center">
                                    <input type="text" class="form-control rounded-pill flex-grow-1"
                                        id="supplement-power" name="supplement-power"
                                        placeholder="Enter Supplement Power" required
                                        value="<?php echo htmlspecialchars($formData['supplement-power']); ?>">
                                    <select class="form-select w-auto ms-2 rounded-pill" id="supplement-power-unit"
                                        name="supplement-power-unit" required>
                                        <option value="Unit" <?php echo ($formData['supplement-power-unit'] == 'Unit') ? 'selected' : ''; ?>>Unit</option>
                                        <option value="iu" <?php echo ($formData['supplement-power-unit'] == 'iu') ? 'selected' : ''; ?>>iu</option>
                                        <option value="mg" <?php echo ($formData['supplement-power-unit'] == 'mg') ? 'selected' : ''; ?>>mg</option>
                                        <option value="mcg" <?php echo ($formData['supplement-power-unit'] == 'mcg') ? 'selected' : ''; ?>>mcg</option>
                                        <option value="gm" <?php echo ($formData['supplement-power-unit'] == 'gm') ? 'selected' : ''; ?>>gm</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Quantity + Measurement Type Dropdown -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-quantity" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Quantity</b></label>
                                <div class="d-flex align-items-center">
                                    <input type="text" class="form-control rounded-pill flex-grow-1"
                                        id="supplement-quantity" name="supplement-quantity"
                                        placeholder="Enter Supplement Quantity" required
                                        value="<?php echo htmlspecialchars($formData['supplement-quantity']); ?>">
                                    <select class="form-select w-auto ms-2 rounded-pill" id="supplement-quantity-unit"
                                        name="supplement-quantity-unit" required>
                                        <option value="Unit" <?php echo ($formData['supplement-quantity-unit'] == 'Unit') ? 'selected' : ''; ?>>Unit</option>
                                        <option value="scoop" <?php echo ($formData['supplement-quantity-unit'] == 'scoop') ? 'selected' : ''; ?>>Scoop
                                        </option>
                                        <option value="pill" <?php echo ($formData['supplement-quantity-unit'] == 'pill') ? 'selected' : ''; ?>>Pill</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-composition" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Composition</b></label>
                                <textarea name="supplement-composition"
                                    id="supplement-composition"><?php echo htmlspecialchars($formData['supplement-composition']); ?></textarea>
                            </div>

                            <div style="text-align:center" class="form-inputs">
                                <button type="submit" name="add-supplement" class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">Add
                                    Supplement</button>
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

    <!-- Place the alert script if needed -->
    <?php if (isset($alertScript))
        echo $alertScript; ?>

</body>

</html>