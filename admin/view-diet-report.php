<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    header("Location: ./login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Nutrition Plan Reports">
    <meta name="description" content="Mags Studios | Nutrition Plan Reports">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Mags Studios | Nutrition Plan Reports</title>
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

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- jsPDF for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- Include HTML2PDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        .card-header {
            background-color: #C16443;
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
                                <h2 class="my-4 text-center text-black">Nutrition Plan</h2>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                </div>
                <!-- container -->
            </div>
            <!-- content -->

            <div class="main">
                <div class="container-fluid row m-0 p-0 d-flex  justify-content-center">
                    <!-- <div class='col-md-2'></div> -->
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <!-- Selection Form -->
                                <form id="report-form" class="row mb-4">
                                    <!-- Trainee Selection -->
                                    <div class="col-md-4 mb-3">
                                        <label for="traineeSelect" class="form-label"><b>Select Trainee</b></label>
                                        <select id="traineeSelect" class="form-control rounded-pill" required>
                                            <option value="">Select Trainee</option>
                                            <!-- Options will be loaded via AJAX -->
                                        </select>
                                    </div>

                                    <!-- Report Method Selection -->
                                    <div class="col-md-2 mb-3">
                                        <label for="methodSelect" class="form-label"><b>Report Method</b></label>
                                        <select id="methodSelect" class="form-control rounded-pill" required>
                                            <option value="method1" selected>Method 1</option>
                                            <option value="method2">Method 2</option>
                                        </select>
                                    </div>

                                    <!-- Date Selection -->
                                    <div class="col-md-4 mb-3">
                                        <label for="dateSelect" class="form-label"><b>Select Date</b></label>
                                        <select id="dateSelect" name="dataSelect" class="form-control rounded-pill"
                                            required>
                                            <option value="" selected disabled>Select Date</option>
                                            <!-- Options will be loaded via AJAX after trainee selection -->
                                        </select>
                                    </div>

                                    <!-- Generate Report Button -->
                                    <div class="col-md-2 mb-3" style="display: flex; align-items: flex-end;">
                                        <button type="submit" id="generateBtn" class="btn rounded-pill text-white w-100"
                                            style="background-color: #14153c;">
                                            Generate
                                        </button>
                                    </div>
                                </form>

                                <!-- Report Content -->
                                <div id="report-content" style="display: none;">
                                    <!-- Report Container - Content will be populated via AJAX -->
                                    <div id="main-report-container">
                                        <!-- Single Report Container -->
                                        <div id="report-container">
                                            <div id="report-header" class="text-center mb-4">
                                                <h3>Nutrition Plan</h3>
                                                <p class="mb-0">Trainee: <span id="report-trainee-name">-</span></p>
                                                <p>Date: <span id="report-date">-</span></p>
                                            </div>

                                            <!-- Trainee Details -->
                                            <div class="card mb-4">
                                                <div class="card-header text-white" id="trainee-details-header">
                                                    <h5 class="mb-0">Trainee Details</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered mb-0 text-center">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th style="vertical-align: middle">Name</th>
                                                                    <th style="vertical-align: middle">Nutrition Plan
                                                                    </th>
                                                                    <th style="vertical-align: middle">Age</th>
                                                                    <th style="vertical-align: middle">Ideal Weight (kg)
                                                                    </th>
                                                                    <th style="vertical-align: middle">Current Weight
                                                                        (kg)</th>
                                                                    <th style="vertical-align: middle">Height (cm)</th>
                                                                    <th style="vertical-align: middle">Recommended
                                                                        Calories (kcal)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><span id="trainee-name">-</span></td>
                                                                    <td><span id="trainee-requirement">-</span></td>
                                                                    <td><span id="trainee-age">-</span></td>
                                                                    <td><span id="trainee-ideal-weight">-</span></td>
                                                                    <td><span id="trainee-current-weight">-</span></td>
                                                                    <td><span id="trainee-height">-</span></td>
                                                                    <td><span
                                                                            id="trainee-calorie-recommendation">-</span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>



                                            <!-- Food Items Table -->
                                            <div class="card mb-4">
                                                <div class="card-header text-white" id="food-items-header">
                                                    <h5 class="mb-0">Food Items</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-bordered table-striped equal-width-table">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th>Food Name</th>
                                                                    <th>Quantity</th>
                                                                    <th>Protein (g)</th>
                                                                    <th>Fat (g)</th>
                                                                    <th>Carbs (g)</th>
                                                                    <th>Calories</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="food-items-table">
                                                                <!-- Will be populated via JavaScript -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Supplement Table  -->
                                            <div id="reportContainer"></div>

                                            <!-- Nutrition Summary -->
                                            <div class="row mb-4">
                                                <!-- Macronutrient Distribution Chart -->
                                                <div class="col-md-6">
                                                    <div class="card h-100">
                                                        <div class="card-header text-white" id="macro-chart-header">
                                                            <h5 class="mb-0">Macronutrient Distribution</h5>
                                                        </div>
                                                        <div
                                                            class="card-body d-flex justify-content-center align-items-center">
                                                            <canvas id="macroChart" width="300" height="300"></canvas>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Required vs Actual Chart -->
                                                <!-- <div class="col-md-6">
                                                    <div class="card h-100">
                                                        <div class="card-header text-white"
                                                            id="comparison-chart-header">
                                                            <h5 class="mb-0">Required vs Actual Calories</h5>
                                                        </div>
                                                        <div
                                                            class="card-body d-flex justify-content-center align-items-center">
                                                            <canvas id="comparisonChart" width="300"
                                                                height="300"></canvas>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <div class="col-md-6">
                                                    <div class="card mb-4 h-100">
                                                        <div class="card-header text-white"
                                                            id="nutrient-progress-header">
                                                            <h5 class="mb-0">Nutrient Progress</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            <!-- Calories -->
                                                            <p><strong>Calories:</strong> <span
                                                                    id="actual-calories">-</span>
                                                                kcal
                                                                <span id="calories-diff" class="ms-2"></span>
                                                            </p>
                                                            <div class="progress mb-3" style="height: 20px;">
                                                                <div id="calories-progress"
                                                                    class="progress-bar bg-primary" role="progressbar"
                                                                    style="width: 0%"></div>
                                                            </div>

                                                            <!-- Protein -->
                                                            <p><strong>Protein:</strong> <span
                                                                    id="actual-protein">-</span> g
                                                                <span id="protein-diff" class="ms-2"></span>
                                                            </p>
                                                            <div class="progress mb-3" style="height: 20px;">
                                                                <div id="protein-progress"
                                                                    class="progress-bar bg-success" role="progressbar"
                                                                    style="width: 0%"></div>
                                                            </div>

                                                            <!-- Fat -->
                                                            <p><strong>Fat:</strong> <span id="actual-fat">-</span> g
                                                                <span id="fat-diff" class="ms-2"></span>
                                                            </p>
                                                            <div class="progress mb-3" style="height: 20px;">
                                                                <div id="fat-progress" class="progress-bar bg-warning"
                                                                    role="progressbar" style="width: 0%"></div>
                                                            </div>

                                                            <!-- Carbs -->
                                                            <p><strong>Carbs:</strong> <span id="actual-carbs">-</span>
                                                                g
                                                                <span id="carbs-diff" class="ms-2"></span>
                                                            </p>
                                                            <div class="progress mb-3" style="height: 20px;">
                                                                <div id="carbs-progress" class="progress-bar bg-info"
                                                                    role="progressbar" style="width: 0%"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Nutrient Progress -->

                                        </div>
                                    </div>
                                </div>

                                <!-- PDF Download Button -->
                                <div class="text-center mb-3" id="download-section" style="display: none;">
                                    <button id="downloadPdfBtn" class="btn rounded-pill text-white"
                                        style="background-color: #14153c;">
                                        <i class="mdi mdi-file-pdf"></i> Download PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class='col-md-2'></div> -->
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        // Global variables for charts
        let macroChart = null;
        // let comparisonChart = null;

        $(document).ready(function () {
            // Load trainees on page load
            loadTrainees();

            // Event listener for trainee selection
            $("#traineeSelect").change(function () {
                const traineeID = $(this).val();
                if (traineeID) {
                    loadDates(traineeID);
                } else {
                    // Reset date select
                    $("#dateSelect").html('<option value="">Select Date</option>');
                    $("#dateSelect").prop('disabled', true);
                }
            });

            // Event listener for report form submission
            $("#report-form").submit(function (e) {
                e.preventDefault();
                const traineeID = $("#traineeSelect").val();
                const planDate = $("#dateSelect").val();
                const methodSelected = $("#methodSelect").val();

                if (traineeID && planDate) {
                    // Reset report content and hide it until new data is loaded
                    $("#report-content").hide();
                    $("#food-items-table").html('');
                    $("#reportContainer").empty();

                    // Store current method for potential reuse
                    window.currentMethod = methodSelected;

                    // Load only the selected method report
                    if (methodSelected === "method1") {
                        loadReport(traineeID, planDate, methodSelected);
                    } else {
                        loadReportMethod2(traineeID, planDate, methodSelected);
                    }
                }
            });

            // Event listener for PDF download
            $("#downloadPdfBtn").click(function () {
                generatePDF();
            });
        });

        // Load trainees for dropdown
        function loadTrainees() {
            $.ajax({
                url: "fetch-trainees.php",
                type: "GET",
                dataType: "json",
                success: function (data) {
                    let options = '<option value="">Select Trainee</option>';
                    if (data.length > 0) {
                        data.forEach(function (trainee) {
                            options += `<option value="${trainee.traineeID}">${trainee.traineeName}</option>`;
                        });
                    }
                    $("#traineeSelect").html(options);
                },
                error: function (xhr, status, error) {
                    console.error("Error loading trainees:", error);
                    alert("Failed to load trainees. Please try again.");
                }
            });
        }

        function loadDates(traineeID) {
            // Get the selected method value
            const selectedMethod = $("#methodSelect").val();

            // Check if method is selected
            if (!selectedMethod) {
                alert("Please select a report method first.");
                return;
            }

            $.ajax({
                url: "fetch-diet-dates.php",
                type: "GET",
                data: {
                    traineeID: traineeID,
                    method: selectedMethod  // Pass the selected method
                },
                dataType: "json",
                success: function (data) {
                    let options = '<option value="">Select Date</option>';
                    if (data.length > 0) {
                        data.forEach(function (item) {
                            // Format date for display (assuming createdAt is in YYYY-MM-DD HH:MM:SS format)
                            const dbDate = item.createdAt;
                            const displayDate = new Date(dbDate).toLocaleString();
                            options += `<option value="${dbDate}">${displayDate}</option>`;
                        });
                        $("#dateSelect").prop('disabled', false);
                    } else {
                        options += '<option value="" disabled>No Nutrition Plans available</option>';
                        $("#dateSelect").prop('disabled', true);
                    }

                    $("#dateSelect").html(options);
                },
                error: function (xhr, status, error) {
                    console.error("Error loading dates:", error);
                    alert("Failed to load Nutrition Plan dates. Please try again.");
                }
            });
        }

        // Also add event listener for method change to reload dates
        $(document).ready(function () {
            $("#methodSelect").change(function () {
                const selectedTrainee = $("#traineeSelect").val();
                if (selectedTrainee) {
                    // Reset date selection and reload dates for new method
                    $("#dateSelect").html('<option value="">Select Date</option>').prop('disabled', true);
                    loadDates(selectedTrainee);
                }
            });
        });

        // Load report data for Method 1
        function loadReport(traineeID, createdAt, method) {
            window.currentTraineeID = traineeID;
            window.currentCreatedAt = createdAt;
            window.currentMethod = method;

            $("#generateBtn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
            $("#generateBtn").prop('disabled', true);

            $.ajax({
                url: "fetch-diet-report.php",
                type: "GET",
                data: {
                    traineeID: traineeID,
                    createdAt: createdAt,
                    method: method   // <-- pass method here
                },
                dataType: "json",
                success: function (data) {
                    $("#generateBtn").html('Generate');
                    $("#generateBtn").prop('disabled', false);

                    if (data.success) {
                        displayReport(data.report);
                        $("#report-content").show();
                        $("#download-section").show();
                    } else {
                        alert("Error: " + data.message);
                    }
                },
                error: function (xhr, status, error) {
                    $("#generateBtn").html('Generate');
                    $("#generateBtn").prop('disabled', false);

                    console.error("Error loading report:", error);
                    console.error("Status:", status);
                    console.error("Response:", xhr.responseText);
                    alert("Failed to load Nutrition Plan report. Please try again.");
                }
            });
        }


        // Load report for Method 2
        function loadReportMethod2(traineeID, createdAt, method) {
            window.currentTraineeID = traineeID;
            window.currentCreatedAt = createdAt;
            window.currentMethod = method;

            // Show loading indicator
            $("#generateBtn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
            $("#generateBtn").prop('disabled', true);

            $.ajax({
                url: "fetch-second-diet-report.php", // Endpoint for Method 2
                type: "GET",
                data: {
                    traineeID: traineeID,
                    createdAt: createdAt,
                    method: method
                },
                dataType: "json",
                success: function (data) {
                    // Reset button
                    $("#generateBtn").html('Generate');
                    $("#generateBtn").prop('disabled', false);

                    if (data.success) {
                        // Use the same display function as Method 1 since we're sharing the same UI
                        displayReport(data.report);
                        // Show report container and download section
                        $("#report-content").show();
                        $("#download-section").show();
                    } else {
                        console.error("Method 2 Error Data:", data);
                        alert("Error (Method 2): " + (data.message || "Unknown error. Please check console for details."));

                        // If Method 2 fails, show more detailed error information
                        console.log("Full response from Method 2:", data);
                    }
                },
                error: function (xhr, status, error) {
                    // Reset button
                    $("#generateBtn").html('Generate');
                    $("#generateBtn").prop('disabled', false);

                    console.error("Error loading Method 2 report:", error);
                    console.error("Status:", status);
                    console.error("Response:", xhr.responseText);

                    try {
                        // Try to parse the error response
                        const errorData = JSON.parse(xhr.responseText);
                        console.log("Parsed error data:", errorData);
                        alert("Failed to load Method 2 report: " + (errorData.message || error));
                    } catch (e) {
                        alert("Failed to load Nutrition Plan report (Method 2). Please check console for details.");
                    }
                }
            });
        }

        // Display report data for both methods
        function displayReport(report) {
            // Log the entire report data to help with debugging
            console.log("Report data received:", report);

            // Make sure we have all the required data
            if (!report) {
                console.error("No report data received");
                alert("Error: No report data received"); trainee - height
                return;
            }

            // Ensure we have numeric values by parsing and providing defaults
            const totalCalories = parseFloat(report.totalCalories || 0);
            const totalProtein = parseFloat(report.totalProtein || 0);
            const totalFat = parseFloat(report.totalFat || 0);
            const totalCarbs = parseFloat(report.totalCarbs || 0);
            const requiredCalories = parseFloat(report.requiredCalories || 0);
            const requiredProtein = parseFloat(report.requiredProtein || 0);
            const requiredFat = parseFloat(report.requiredFat || 0);
            const requiredCarbs = parseFloat(report.requiredCarbs || 0);

            // Update header
            $("#report-trainee-name").text(report.traineeName || "Unknown");
            $("#report-date").text(new Date(report.planDate).toLocaleDateString());

            // Update trainee details
            $("#trainee-name").text(report.traineeName || "Unknown");
            $("#trainee-requirement").text(report.planRequirement || "Not specified");
            $("#trainee-age").text(report.traineeAge || "Not specified");
            $("#trainee-height").text(report.traineeHeight || "Not specified");
            $("#trainee-current-weight").text(report.traineeCurrentWeight || "Not specified");
            $("#trainee-ideal-weight").text(report.traineeIdealWeight || "Not specified");
            $("#trainee-ideal-weight").text(report.traineeIdealWeight || "Not specified");
            $("#trainee-calorie-recommendation").text(report.traineeDailyCalorieRecommendation || "Not specified");

            // Update actual values with safety checks
            $("#actual-calories").text(totalCalories.toFixed(1));
            $("#actual-protein").text(totalProtein.toFixed(1));
            $("#actual-fat").text(totalFat.toFixed(1));
            $("#actual-carbs").text(totalCarbs.toFixed(1));

            // Create a normalized report object with safe values for further processing
            const normalizedReport = {
                ...report,
                totalCalories,
                totalProtein,
                totalFat,
                totalCarbs,
                requiredCalories,
                requiredProtein,
                requiredFat,
                requiredCarbs
            };

            // Update progress bars
            updateProgressBars(normalizedReport);

            // Update food items table
            updateFoodItemsTable(normalizedReport);

            // Update charts
            updateCharts(normalizedReport);

            // Clear previous content
            $("#reportContainer").empty();

            // Display supplements data
            updateSupplementsTable(normalizedReport);
        }

        // Update progress bars and difference indicators
        function updateProgressBars(report) {
            // Function to format difference text with color
            function formatDifference(actual, required) {
                if (isNaN(actual) || isNaN(required) || required === 0) {
                    return '<span class="text-secondary">(No data)</span>';
                }

                const diff = actual - required;
                const sign = diff > 0 ? '+' : '';
                const colorClass = diff > 0 ? 'text-success' : (diff < 0 ? 'text-danger' : 'text-secondary');
                return `<span class="${colorClass}">(${sign}${diff.toFixed(1)} kcal ${diff > 0 ? 'excess' : 'deficit'})</span>`;
            }

            // Calculate percentages (capped at 100%) with safety checks
            const caloriesPercent = Math.min(100, (report.totalCalories && report.requiredCalories) ?
                (report.totalCalories / report.requiredCalories * 100) || 0 : 0);
            const proteinPercent = Math.min(100, (report.totalProtein && report.requiredProtein) ?
                (report.totalProtein / report.requiredProtein * 100) || 0 : 0);
            const fatPercent = Math.min(100, (report.totalFat && report.requiredFat) ?
                (report.totalFat / report.requiredFat * 100) || 0 : 0);
            const carbsPercent = Math.min(100, (report.totalCarbs && report.requiredCarbs) ?
                (report.totalCarbs / report.requiredCarbs * 100) || 0 : 0);

            // Update progress bars
            $("#calories-progress").css("width", caloriesPercent + "%");
            $("#protein-progress").css("width", proteinPercent + "%");
            $("#fat-progress").css("width", fatPercent + "%");
            $("#carbs-progress").css("width", carbsPercent + "%");

            // Update difference indicators
            $("#calories-diff").html(formatDifference(report.totalCalories, report.requiredCalories));
            $("#protein-diff").html(formatDifference(report.totalProtein, report.requiredProtein));
            $("#fat-diff").html(formatDifference(report.totalFat, report.requiredFat));
            $("#carbs-diff").html(formatDifference(report.totalCarbs, report.requiredCarbs));
        }

        // Update food items table
        function updateFoodItemsTable(report) {
            let tableHTML = '';

            // Get food data array with safety check
            const foodData = report.foodData || [];

            if (foodData.length === 0) {
                tableHTML = '<tr><td colspan="7" class="text-center">No food items found</td></tr>';
            } else {

                // Create table rows
                for (let i = 0; i < foodData.length; i++) {
                    const foodItem = foodData[i] || {};
                    const protein = parseFloat(foodItem.protein || 0).toFixed(1);
                    const fat = parseFloat(foodItem.fat || 0).toFixed(1);
                    const carbs = parseFloat(foodItem.carbs || 0).toFixed(1);
                    const calories = parseFloat(foodItem.calories || 0).toFixed(1);

                    tableHTML += `<tr>
                <td>
                    ${foodItem.foodLink
                            ? `<a href="${foodItem.foodLink}" target="_blank" rel="noopener noreferrer">${foodItem.foodName || 'Unknown'}</a>`
                            : (foodItem.foodName || 'Unknown')}
                </td>

                <td>${foodItem.quantity || '0'}</td>
                <td>${protein}</td>
                <td>${fat}</td>
                <td>${carbs}</td>
                <td>${calories} (kcal)</td>
            </tr>`;
                }
            }

            // Update table body
            $("#food-items-table").html(tableHTML);
        }

        // Display supplements table
        function updateSupplementsTable(report) {
            // Check if supplements data exists and is an array
            const supplementsData = Array.isArray(report.supplementsData) ? report.supplementsData : [];

            if (supplementsData.length > 0) {
                $("#reportContainer").append(`
            <div class="card mb-4">
                <div class="card-header text-white">
                    <h5 class="mb-0">Supplements Data</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive supplement-table">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Supplement Name</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Power</th>
                                    <th>Brand</th>
                                    <th>Dosage</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${supplementsData.map(supplement => `
                                    <tr id="row-${supplement.id}">
                                        <td>
                                            ${supplement.links
                        ? `<a href="${supplement.links}" target="_blank" rel="noopener noreferrer">${supplement.name || 'Unknown'}</a>`
                        : (supplement.name || 'Unknown')}
                                        </td>
                                        <td>${supplement.type || 'Not specified'}</td>
                                        <td>${supplement.quantity || 'Not specified'}</td>
                                        <td>${supplement.power || 'Not specified'}</td>
                                        <td>${supplement.brand || 'Not specified'}</td>
                                        <td>${supplement.dosage || 'Not specified'}</td>
                                    </tr>

                                `).join('')}
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        `);
            } else {
                $("#reportContainer").append(`
            <div class="card mb-4">
                <div class="card-header text-white">
                    <h5 class="mb-0">Supplements Data</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive supplement-table">
                        <table class="table table-bordered table-striped">
                            <tbody><tr><td colspan="2" class="text-center">No Supplement Data Found</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        `);
            }
        }

        // Update charts
        function updateCharts(report) {
            // Destroy existing charts if they exist
            if (macroChart) macroChart.destroy();
            // if (comparisonChart) comparisonChart.destroy();

            // Create macronutrient distribution chart (pie chart)
            const macroCtx = document.getElementById('macroChart').getContext('2d');

            // Calculate total calories with safety checks
            const proteinCal = report.totalProtein || 0;
            const fatCal = report.totalFat || 0;
            const carbsCal = report.totalCarbs || 0;
            const totalCalories = proteinCal + fatCal + carbsCal;

            // Prepare labels with values and percentages
            const proteinPct = totalCalories > 0 ? Math.round((proteinCal / totalCalories) * 100) : 0;
            const fatPct = totalCalories > 0 ? Math.round((fatCal / totalCalories) * 100) : 0;
            const carbsPct = totalCalories > 0 ? Math.round((carbsCal / totalCalories) * 100) : 0;

            const labels = [
                `Protein: ${proteinCal.toFixed(1)} g (${proteinPct}%)`,
                `Fat: ${fatCal.toFixed(1)} g (${fatPct}%)`,
                `Carbs: ${carbsCal.toFixed(1)} g (${carbsPct}%)`
            ];

            macroChart = new Chart(macroCtx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: [proteinCal, fatCal, carbsCal],
                        backgroundColor: ['#28a745', '#ffc107', '#17a2b8']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return ''; // Return an empty string to hide the default label
                                },
                                title: function (context) {
                                    return context[0].label; // Display the label as the title
                                }
                            }
                        }
                    }
                }
            });

            // Create required vs actual comparison chart (bar chart)
            // const comparisonCtx = document.getElementById('comparisonChart').getContext('2d');

            // Make sure we have valid values for the chart
            const requiredValues = [
                parseFloat(report.requiredCalories) || 0,
                (parseFloat(report.requiredProtein) || 0) * 4,
                (parseFloat(report.requiredFat) || 0) * 9,
                (parseFloat(report.requiredCarbs) || 0) * 4
            ];

            const actualValues = [
                parseFloat(report.totalCalories) || 0,
                (parseFloat(report.totalProtein) || 0) * 4,
                (parseFloat(report.totalFat) || 0) * 9,
                (parseFloat(report.totalCarbs) || 0) * 4
            ];

            // comparisonChart = new Chart(comparisonCtx, {
            //     type: 'bar',
            //     data: {
            //         labels: ['Calories', 'Protein', 'Fat', 'Carbs'],
            //         datasets: [{
            //             label: 'Required',
            //             data: requiredValues,
            //             backgroundColor: 'rgba(54, 162, 235, 0.5)',
            //             borderColor: 'rgba(54, 162, 235, 1)',
            //             borderWidth: 1
            //         },
            //         {
            //             label: 'Actual',
            //             data: actualValues,
            //             backgroundColor: 'rgba(255, 99, 132, 0.5)',
            //             borderColor: 'rgba(255, 99, 132, 1)',
            //             borderWidth: 1
            //         }]
            //     },
            //     options: {
            //         responsive: true,
            //         plugins: {
            //             legend: {
            //                 position: 'bottom'
            //             }
            //         },
            //         scales: {
            //             y: {
            //                 beginAtZero: true,
            //                 title: {
            //                     display: true,
            //                     text: 'Calories (kcal)'
            //                 }
            //             }
            //         }
            //     }
            // });
        }

        // Delete supplement record 
        function deleteSupplement(supplementId) {
            // Ensure supplementId is converted to a string
            supplementId = String(supplementId).trim();

            // Get trainee ID from the global context or from the page
            const traineeID = window.currentTraineeID;

            // Confirm deletion
            if (!confirm('Are you sure you want to delete this supplement?')) {
                return;
            }

            // Validate trainee ID and supplement ID
            if (!traineeID) {
                alert('Trainee ID is not available. Please regenerate the report and try again.');
                return;
            }

            if (!supplementId) {
                alert('Supplement ID is missing.');
                return;
            }

            // Disable delete button to prevent multiple clicks
            const deleteBtn = document.getElementById(`deleteBtn-${supplementId}`);
            if (deleteBtn) {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = 'Deleting...';
            }

            // Prepare data for deletion
            const data = {
                supplementId: supplementId,
                traineeId: traineeID
            };

            // Log the data being sent for debugging
            console.log('Deletion Request Data:', data);
            console.log('Type of supplementId:', typeof (data.supplementId));

            // Send delete request
            fetch('delete-trainee-supplement.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
                .then(response => {
                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('Response is not JSON. Check server-side script.');
                    }
                    return response.json();
                })
                .then(result => {
                    console.log('Deletion Response:', result);

                    if (result.success) {
                        // Remove the row from the table
                        const rowToRemove = document.getElementById(`row-${supplementId}`);
                        if (rowToRemove) {
                            rowToRemove.remove();
                        }

                        // Show success message
                        alert('Supplement deleted successfully');
                    } else {
                        // Show error message
                        alert('Failed to delete supplement: ' + (result.message || 'Unknown error'));

                        // Additional debugging
                        console.error('Supplement Deletion Failed:', {
                            supplementId: supplementId,
                            traineeId: traineeID,
                            errorMessage: result.message
                        });
                    }
                })
                .catch(error => {
                    // Handle network errors or parsing errors
                    console.error('Deletion Error:', error);
                    alert("Supplement Deleted")
                    $('#generateBtn').click();
                })
                .finally(() => {
                    // Re-enable the button
                    if (deleteBtn) {
                        deleteBtn.disabled = false;
                        deleteBtn.innerHTML = 'Delete';
                    }
                });
        }

        // Download PDF
        function generatePDF() {
            $("#downloadPdfBtn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generating PDF...');
            $("#downloadPdfBtn").prop('disabled', true);

            const { jsPDF } = window.jspdf;

            const traineeName = $("#report-trainee-name").text().trim().replace(/\s+/g, '_');
            const reportDate = $("#report-date").text().trim().replace(/\//g, '-');
            const filename = `Diet_Plan_${traineeName}_${reportDate}.pdf`;

            const reportElement = document.getElementById('main-report-container');

            const logoUrl = '../assets/images/0/logo/mmc-logo4.png'; // Replace this with your actual logo path

            const loadImage = (src) => {
                return new Promise((resolve, reject) => {
                    const img = new Image();
                    img.crossOrigin = 'anonymous'; // Ensure cross-origin if necessary
                    img.onload = () => resolve(img);
                    img.onerror = reject;
                    img.src = src;
                });
            };

            Promise.all([
                html2canvas(reportElement, {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    scrollX: 0,
                    scrollY: -window.scrollY
                }),
                loadImage(logoUrl)
            ]).then(([canvas, logo]) => {
                const pdf = new jsPDF('p', 'mm', 'a4');
                const pageWidth = 210;
                const pageHeight = 297;
                const margin = 10;

                const imgWidth = pageWidth - 2 * margin;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                const logoWidth = 40; // Adjust logo size as needed
                const logoHeight = (logo.height * logoWidth) / logo.width;

                let yOffset = 0;

                while (yOffset < canvas.height) {
                    const sectionCanvas = document.createElement('canvas');
                    const sectionHeight = Math.min(canvas.height - yOffset, (pageHeight - (2 * margin + logoHeight)) * (canvas.width / imgWidth));

                    sectionCanvas.width = canvas.width;
                    sectionCanvas.height = sectionHeight;

                    const ctx = sectionCanvas.getContext('2d');
                    ctx.drawImage(canvas, 0, yOffset, canvas.width, sectionHeight, 0, 0, canvas.width, sectionHeight);

                    if (yOffset > 0) pdf.addPage();

                    // Add logo at top center
                    const logoX = (pageWidth - logoWidth) / 2;
                    pdf.addImage(logo, 'PNG', logoX, margin, logoWidth, logoHeight);

                    // Then add section image below logo
                    const contentY = margin + logoHeight + 5; // spacing after logo
                    const contentHeight = (sectionHeight * imgWidth) / canvas.width;
                    pdf.addImage(sectionCanvas.toDataURL('image/png'), 'PNG', margin, contentY, imgWidth, contentHeight);

                    yOffset += sectionHeight;
                }

                pdf.save(filename);

                $("#downloadPdfBtn").html('<i class="mdi mdi-file-pdf"></i> Download PDF');
                $("#downloadPdfBtn").prop('disabled', false);
            }).catch(error => {
                console.error("Error generating PDF:", error);
                alert("Failed to generate PDF. Please try again.");

                $("#downloadPdfBtn").html('<i class="mdi mdi-file-pdf"></i> Download PDF');
                $("#downloadPdfBtn").prop('disabled', false);
            });
        }
    </script>




    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Daterangepicker js -->
    <script src="assets/vendor/daterangepicker/moment.min.js"></script>
    <script src="assets/vendor/daterangepicker/daterangepicker.js"></script>

    <!-- App js -->
    <script src="assets/js/app.min.js"></script>
</body>

</html>