<?php 
	require_once "./db-creds.php"; 
	session_start();
    
	$title = $industry = $fromsalary = $tosalary = $company = $position = $responsibilities = $location = '';

    if($_SESSION['admin-login'] != true){
        header("Location: ");
    }       

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        $title = $_POST['job-title'];
        $industry = $_POST['industry'];
        $fromsalary = $_POST['fromsalary'];
        $tosalary = $_POST['tosalary'];
        $company = $_POST['company'];
        $position = $_POST['position'];
        $responsibilities = $_POST['responsibilities'];
        $benefits = $_POST['benefits'];

        $sql = "INSERT INTO vacancy (title, city, state, country, industry, fromsalary, tosalary, company, jdescription, responsibilities, benefits) VALUES ('$title', '$city', '$state', '$country', '$industry', '$fromsalary', '$tosalary', '$company', '$position', '$responsibilities', '$benefits')";
        // $result = mysqli_query($link, $sql);
        if(mysqli_query($link, $sql)){
            echo '<script>alert("Record Inserted Successfully !"'.$location.')</script>';
            header("Location: https://betterfuturesolutions.com/admin/view-vacancy.php");
        }else{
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
                    'a11ychecker','advlist','advcode','advtable','autolink','checklist','export',
                    'lists','link','image','charmap','preview','anchor','searchreplace','visualblocks',
                    'powerpaste','fullscreen','formatpainter','insertdatetime','media','table','help','wordcount'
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
                                    <h2 class="my-4 text-center text-black">Add Trainee Record</h2>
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
                            <form class="px-2 pb-5 pt-0" action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>' method='POST'> 

                                <div class="mb-3 form-inputs">
                                    <label for="job-title" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Job Title</b></label>
                                    <input type="text" class="form-control rounded-pill" id="job-title" name="job-title" placeholder="Enter Title">
                                </div>
                                
                                <div class="mb-3 form-inputs">
                                    <label for="industry" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Job Industry</b></label>
                                    <input type="text" class="form-control rounded-pill" placeholder="Enter Job Industry" id="industry" name="industry">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3 form-inputs">
                                            <label for="country" class="form-label" style="color:#3c3c3c; font-size:medium">Country <span style="color:red">*</span></label>
                                            <select name="country" id="countryId" class="form-control rounded-pill" onchange="getStatesByCountry();" required>
                                                <option value="" selected disabled>Select Country</option>
                                                <?php
                                                    if ($allCountries->num_rows > 0 ){
                                                        while ($country = $allCountries->fetch_object() ) {
                                                            $countryId = $country->id;
                                                            $countryName = $country->name;?>
                                                            <option value="<?php echo $countryId;?>"><?php echo $countryName;?></option>
                                                        <?php }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 form-inputs">
                                            <label for="state" class="form-label" style="color:#3c3c3c; font-size:medium">State <span style="color:red">*</span></label>
                                            <select class="form-control rounded-pill" name="state" id="stateId" onchange="getCityByState();" required>
                                                <option value="" selected disabled>Select State</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 form-inputs">
                                            <label for="city" class="form-label" style="color:#3c3c3c; font-size:medium">City <span style="color:red">*</span></label>
                                            <select class="form-control rounded-pill" name="city" id="cityDiv" required>
                                                <option value="" selected disabled>Select City</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="fromsalary" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Salary Range - From:</b></label>
                                        <input type="text" class="form-control rounded-pill" placeholder="Enter Salary Range - From" id="fromsalary" name="fromsalary">
                                    </div>
                                
                                    <div class="col-md-6 mb-3 form-inputs">
                                        <label for="tosalary" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Salary Range - To:</b></label>
                                        <input type="text" class="form-control rounded-pill" placeholder="Enter Salary Range - To" id="tosalary" name="tosalary">
                                    </div>
                                </div>

                                <div class="mb-3 form-inputs">
                                    <label for="company" class="form-label" style="color:#3c3c3c; font-size:medium"><b>About The Hiring Company</b></label>
                                    <textarea class="form-control rounded" rows='5' id="company" name="company" placeholder="Enter Company Details"></textarea>
                                </div>

                                <div class="mb-3 form-inputs">
                                    <label for="position" class="form-label" style="color:#3c3c3c; font-size:medium"><b>About The Position</b></label>
                                    <textarea class="form-control rounded" rows='5' id="position" name="position" placeholder="Enter Details About Position"></textarea>
                                </div>

                                <div class="mb-3 form-inputs">
                                    <label for="responsibilities" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Candidate Responsibilities</b></label>
                                    <textarea class="form-control rounded" rows='5' id="responsibilities" name="responsibilities" placeholder="Enter Candidate Responsibilities"></textarea>
                                </div>

                                <div class="mb-3 form-inputs">
                                    <label for="benefits" class="form-label" style="color:#3c3c3c; font-size:medium"><b>Company Benefits</b></label>
                                    <textarea class="form-control rounded" rows='5' id="benefits" name="benefits" placeholder="Enter Company Benefits"></textarea>
                                </div>

                                <div style="text-align:center" class="form-inputs">
                                    <button type="submit" class="btn rounded-pill mt-2 text-white" style="width:300px; max-width: 100%;background-color: #14153c;">Submit</button>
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
                                <script>document.write(new Date().getFullYear())</script> © Mags Studios - Developed by <b><a href="https://digimag.co.in" target="_blank">DigiMAG</a></b>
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
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src="assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
        <script src="assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

        <!-- Dashboard App js -->
        <script src="assets/js/pages/dashboard.js"></script>


        <!-- App js -->
        <script src="assets/js/app.min.js"></script>

    </body>
</html> 