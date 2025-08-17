<?php

require_once './db-creds.php';

$update_id = $_COOKIE['d_update_id'];

$sql2 = "SELECT * FROM trainee WHERE traineeID=$update_id";
$result2 = mysqli_query($link, $sql2);
if (mysqli_query($link, $sql2)) {
    $row2 = mysqli_fetch_array($result2, MYSQLI_ASSOC);
} else {
    echo 'Error: ' . $sql2 . '<br>' . mysqli_error($link);
}

$update_traineeName = $row2['traineeName'];
$update_traineeEmail = $row2['traineeEmail'];
$update_traineePhone = $row2['traineePhone'];
$update_traineeAge = $row2['traineeAge'];
$update_traineeHeight = $row2['traineeHeight'];
$update_traineeGender = $row2['traineeGender'];
$update_traineeCurrentWeight = $row2['traineeCurrentWeight'];
$update_traineeIdealWeight = $row2['traineeIdealWeight'];
$update_traineePlan = $row2['traineeRequirement'];
$update_traineeFoodPreference = $row2['traineeFoodPreference'];



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $u_trainee_name = $_POST['trainee-name'];
    $u_trainee_email = $_POST['trainee-email'];
    $u_trainee_phone = $_POST['trainee-phone'];
    $u_trainee_age = $_POST['trainee-age'];
    $u_trainee_gender = $_POST['trainee-gender'];
    $u_trainee_height = $_POST['trainee-height'];
    $u_trainee_current_weight = $_POST['trainee-current-weight'];
    $u_trainee_ideal_weight = $_POST['trainee-ideal-weight'];
    $u_trainee_plan = $_POST['trainee-requirement'];
    $u_trainee_food_preference = $_POST['trainee-food-preference'];


    // Recalculate Ideal Body Weight (IBW)
    $ibw = ($u_trainee_gender === 'male') ? $u_trainee_height - 100 : $u_trainee_height - 105;

    // Plan multipliers
    $planMultipliers = [
        'super-deficit' => 20,
        'deficit' => 25,
        'maintenance' => 30,
        'surplus' => 35,
        'surplus-40' => 40,
        'super-surplus' => 45
    ];

    // Recalculate daily calorie recommendation
    $dailyCalorie = isset($planMultipliers[$u_trainee_plan]) ? $ibw * $planMultipliers[$u_trainee_plan] : 0;

    // Update SQL with the recalculated calorie recommendation
    $sql = "UPDATE trainee 
    SET traineeName = '$u_trainee_name',
        traineeEmail = '$u_trainee_email',
        traineePhone = '$u_trainee_phone',
        traineeAge = '$u_trainee_age',
        traineeGender = '$u_trainee_gender',
        traineeHeight = '$u_trainee_height',
        traineeCurrentWeight = '$u_trainee_current_weight',
        traineeIdealWeight = '$u_trainee_ideal_weight',
        traineeRequirement = '$u_trainee_plan',
        traineeDailyCalorieRecommendation = '$dailyCalorie',
        traineeFoodPreference = '$u_trainee_food_preference'
    WHERE traineeID = $update_id";


    if (mysqli_query($link, $sql)) {
        echo '<script>
                alert("Record Updated Successfully!");
                window.location="./view-all-trainee-records.php";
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
    <div class="wrapper">

        <?php include './header.php' ?>

        <div class="content-page">
            <div class="content">

                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h2 class="my-4 text-center text-black">Update Trainee Record</h2>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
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
                                    name="trainee-name" placeholder="Enter Full Name"
                                    value="<?php echo htmlspecialchars($update_traineeName); ?>">
                            </div>

                            <!-- Trainee Email -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-email" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Email</b></label>
                                <input type="email" class="form-control rounded-pill" id="trainee-email"
                                    name="trainee-email" placeholder="Enter Email ID"
                                    value="<?php echo htmlspecialchars($update_traineeEmail); ?>">
                            </div>

                            <!-- Trainee Phone No. -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-phone" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Phone Number</b></label>
                                <input type="text" class="form-control rounded-pill" id="trainee-phone"
                                    name="trainee-phone" placeholder="Enter Phone Number"
                                    value="<?php echo htmlspecialchars($update_traineePhone); ?>">
                            </div>

                            <!-- Trainee Age -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-age" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Age (in years)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-age"
                                    name="trainee-age" placeholder="Enter Age"
                                    value="<?php echo htmlspecialchars($update_traineeAge); ?>">
                            </div>

                            <!-- Trainee Gender -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-gender" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">Trainee Gender</label>
                                <select class="form-control rounded-pill" name="trainee-gender" id="trainee-gender"
                                    required>
                                    <option value="" disabled>Select Gender</option>
                                    <option value="male" <?php if ($update_traineeGender == "male")
                                        echo "selected"; ?>>
                                        Male</option>
                                    <option value="female" <?php if ($update_traineeGender == "female")
                                        echo "selected"; ?>>Female</option>
                                </select>
                            </div>

                            <!-- Trainee Height -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-height" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Height (in cm)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-height"
                                    name="trainee-height" placeholder="Enter Height"
                                    value="<?php echo htmlspecialchars($update_traineeHeight); ?>">
                            </div>

                            <!-- Trainee Current Weight -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-current-weight" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Current Weight (in
                                        kg)</b></label>
                                <input type="number" class="form-control rounded-pill" id="trainee-current-weight"
                                    name="trainee-current-weight" placeholder="Enter Current Weight"
                                    value="<?php echo htmlspecialchars($update_traineeCurrentWeight); ?>" step="0.01">
                            </div>

                            <!-- Trainee Ideal Weight -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-ideal-weight" class="form-label"
                                    style="color:#3c3c3c; font-size:medium"><b>Trainee Ideal Weight (in kg)</b></label>
                                <input type="text" class="form-control rounded-pill" id="trainee-ideal-weight"
                                    name="trainee-ideal-weight" placeholder="Ideal Weight"
                                    value="<?php echo htmlspecialchars($update_traineeIdealWeight); ?>" readonly
                                    step="0.01">
                            </div>

                            <!-- Trainee Plan Requirement -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-requirement" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">
                                    <b>Trainee Plan Requirement</b>
                                </label>
                                <select class="form-control rounded-pill" name="trainee-requirement"
                                    id="trainee-requirement" required>
                                    <option value="" disabled <?php if (empty($update_traineePlan))
                                        echo 'selected'; ?>>Select Plan</option>
                                    <option value="super-deficit" <?php if ($update_traineePlan == "super-deficit")
                                        echo "selected"; ?>>Super Deficit (IBW*20)</option>
                                    <option value="deficit" <?php if ($update_traineePlan == "deficit")
                                        echo "selected"; ?>>Calories Deficit (IBW*25)</option>
                                    <option value="maintenance" <?php if ($update_traineePlan == "maintenance")
                                        echo "selected"; ?>>Maintenance (IBW*30)</option>
                                    <option value="surplus" <?php if ($update_traineePlan == "surplus")
                                        echo "selected"; ?>>Surplus (IBW*35)</option>
                                    <option value="surplus-40" <?php if ($update_traineePlan == "surplus-40")
                                        echo "selected"; ?>>Surplus 40 (IBW*40)</option>
                                    <option value="super-surplus" <?php if ($update_traineePlan == "super-surplus")
                                        echo "selected"; ?>>Super Surplus 45 (IBW*45)</option>
                                </select>
                            </div>

                            <!-- Trainee Food Preference -->
                            <div class="col-md-6 mb-3 form-inputs">
                                <label for="trainee-food-preference" class="form-label"
                                    style="color:#3c3c3c; font-size:medium">
                                    <b>Trainee Food Preference</b>
                                </label>
                                <select class="form-control rounded-pill" name="trainee-food-preference"
                                    id="trainee-food-preference" required>
                                    <option value="" disabled <?php if (empty($update_traineeFoodPreference))
                                        echo 'selected'; ?>>Select Food Preference</option>
                                    <option value="veg" <?php if ($update_traineeFoodPreference == "veg")
                                        echo "selected"; ?>>Veg</option>
                                    <option value="non-veg" <?php if ($update_traineeFoodPreference == "non-veg")
                                        echo "selected"; ?>>
                                        Non-Veg</option>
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

            <script>
                // Calculate Ideal Weight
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

                document.getElementById('trainee-height').addEventListener('input', calculateIdealWeight);
                document.getElementById('trainee-gender').addEventListener('change', calculateIdealWeight);
            </script>
</body>

</html>