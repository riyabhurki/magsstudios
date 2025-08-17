<?php
require_once "./db-creds.php";
session_start();

if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
    exit();
}

// Get supplement ID from cookie or direct GET parameter
$supplement_id = 0;
if (isset($_COOKIE['d_update_supplement_id'])) {
    $supplement_id = intval($_COOKIE['d_update_supplement_id']);
} elseif (isset($_GET['id'])) {
    $supplement_id = intval($_GET['id']);
}

// If no ID is set, redirect to all supplements
if ($supplement_id <= 0) {
    header("Location: ./view-all-supplements.php");
    exit();
}

// Fetch supplement data
$sql = "SELECT * FROM supplements WHERE id = $supplement_id";
$result = mysqli_query($link, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: ./view-all-supplements.php");
    exit();
}

$supplement = mysqli_fetch_assoc($result);

// Parse the power and quantity values that were stored with units
$powerParts = explode(' ', $supplement['supplementPower']);
$quantityParts = explode(' ', $supplement['supplementQuantity']);

$powerValue = isset($powerParts[0]) ? $powerParts[0] : '';
$powerUnit = isset($powerParts[1]) ? $powerParts[1] : 'Unit';
$quantityValue = isset($quantityParts[0]) ? $quantityParts[0] : '';
$quantityUnit = isset($quantityParts[1]) ? $quantityParts[1] : 'Unit';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update-supplement'])) {
    // Retrieve and sanitize input data
    $supplementName = mysqli_real_escape_string($link, $_POST['supplement-name']);
    $supplementPower = mysqli_real_escape_string($link, $_POST['supplement-power']);
    $supplementPowerUnit = mysqli_real_escape_string($link, $_POST['supplement-power-unit']);
    $supplementQuantity = mysqli_real_escape_string($link, $_POST['supplement-quantity']);
    $supplementQuantityUnit = mysqli_real_escape_string($link, $_POST['supplement-quantity-unit']);
    $supplementBrand = mysqli_real_escape_string($link, $_POST['supplement-brand']);
    $supplementType = mysqli_real_escape_string($link, $_POST['supplement-type']);
    $supplementLink = mysqli_real_escape_string($link, $_POST['supplement-link']);
    $supplementComposition = mysqli_real_escape_string($link, $_POST['supplement-composition']);

    // Concatenate values with their respective units
    $fullSupplementPower = $supplementPower . " " . $supplementPowerUnit;
    $fullSupplementQuantity = $supplementQuantity . " " . $supplementQuantityUnit;

    if (empty($supplementLink)) {
    $supplementLink = 'NA';
}

    // Update data in the supplements table
    $update_sql = "UPDATE supplements SET 
        supplementName = '$supplementName', 
        supplementPower = '$fullSupplementPower', 
        supplementQuantity = '$fullSupplementQuantity', 
        supplementBrand = '$supplementBrand',
        supplementType = '$supplementType',
        supplementLink = '$supplementLink',
        supplementComposition = '$supplementComposition'
        WHERE id = $supplement_id";

    if (mysqli_query($link, $update_sql)) {
        echo '<script>
            alert("Supplement updated successfully!");
            window.location.href = "view-all-supplements.php";
        </script>';
        exit();
    } else {
        $error_message = "Error updating supplement: " . mysqli_error($link);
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
                                <div class="page-title-right">
                                    <a href="view-all-supplements.php" class="btn btn-secondary btn-sm">
                                        <i class="mdi mdi-arrow-left"></i> Back to All Supplements
                                    </a>
                                </div>
                                <h2 class="my-4 text-black">Update Supplement</h2>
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
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <form class="row px-2 pb-5 pt-0" action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $supplement_id; ?>'
                            method='POST'>

                            <!-- Supplement Name -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-name" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Name</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-name"
                                    name="supplement-name" placeholder="Enter Supplement Name" 
                                    value="<?php echo htmlspecialchars($supplement['supplementName']); ?>" required>
                            </div>

                            <!-- Brand -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-brand" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Brand</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-brand"
                                    name="supplement-brand" placeholder="Enter Supplement Brand" 
                                    value="<?php echo htmlspecialchars($supplement['supplementBrand']); ?>" required>
                            </div>

                            <!-- Type -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-type" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Type</b></label>
                                    <select name="supplement-type" class="form-select rounded-pill" id="supplement-type" required>
                                        <option value="">Select Type</option>
                                        <option value="Supplements" <?php echo ($supplement['supplementType'] == 'Supplements') ? 'selected' : ''; ?>>Supplements</option>
                                        <option value="Performance" <?php echo ($supplement['supplementType'] == 'Performance') ? 'selected' : ''; ?>>Performance</option>
                                        <option value="Nootropics" <?php echo ($supplement['supplementType'] == 'Nootropics') ? 'selected' : ''; ?>>Nootropics</option>
                                        <option value="Herbs" <?php echo ($supplement['supplementType'] == 'Herbs') ? 'selected' : ''; ?>>Herbs</option>
                                        <option value="Sleep" <?php echo ($supplement['supplementType'] == 'Sleep') ? 'selected' : ''; ?>>Sleep</option>
                                    </select>
                            </div>

                            <!-- Link -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-link" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Supplement Link</b></label>
                                <input type="text" class="form-control rounded-pill" id="supplement-link"
                                    name="supplement-link" placeholder="Enter Supplement Link" 
                                    value="<?php echo htmlspecialchars($supplement['supplementLink']); ?>">
                            </div>

                            <!-- Power + Unit Dropdown -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="supplement-power" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Power</b></label>
                                <div class="d-flex align-items-center">
                                    <input type="text" class="form-control rounded-pill flex-grow-1"
                                        id="supplement-power" name="supplement-power"
                                        placeholder="Enter Supplement Power" value="<?php echo $powerValue; ?>" required>
                                    <select class="form-select w-auto ms-2 rounded-pill" id="supplement-power-unit"
                                        name="supplement-power-unit" required>
                                        <option value="Unit" <?php echo ($powerUnit == 'Unit') ? 'selected' : ''; ?>>Unit</option>
                                        <option value="iu" <?php echo ($powerUnit == 'iu') ? 'selected' : ''; ?>>iu</option>
                                        <option value="mg" <?php echo ($powerUnit == 'mg') ? 'selected' : ''; ?>>mg</option>
                                        <option value="mcg" <?php echo ($powerUnit == 'mcg') ? 'selected' : ''; ?>>mcg</option>
                                        <option value="gm" <?php echo ($powerUnit == 'gm') ? 'selected' : ''; ?>>gm</option>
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
                                        placeholder="Enter Supplement Quantity" value="<?php echo $quantityValue; ?>" required>
                                    <select class="form-select w-auto ms-2 rounded-pill" id="supplement-quantity-unit"
                                        name="supplement-quantity-unit" required>
                                        <option value="Unit" <?php echo ($quantityUnit == 'Unit') ? 'selected' : ''; ?>>Unit</option>
                                        <option value="scoop" <?php echo ($quantityUnit == 'scoop') ? 'selected' : ''; ?>>Scoop</option>
                                        <option value="pill" <?php echo ($quantityUnit == 'pill') ? 'selected' : ''; ?>>Pill</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Composition -->
                            <div class="col-md-12 mb-3 form-inputs">
                                <label for="supplement-composition" class="form-label"
                                style="color:#3c3c3c; font-size:medium"><b>Supplement Composition</b></label>
                                <textarea name="supplement-composition" id="supplement-composition"><?php echo htmlspecialchars($supplement['supplementComposition']); ?></textarea>
                            </div>

                            <div style="text-align:center" class="form-inputs">
                                <button type="submit" name="update-supplement" class="btn rounded-pill mt-2 text-white"
                                    style="width:300px; max-width: 100%; background-color: #14153c;">Update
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

    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

</body>

</html>