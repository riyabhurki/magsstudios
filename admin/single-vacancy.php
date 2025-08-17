<?php 
    require_once "./db-creds.php";
    session_start();

    if($_SESSION['admin-login'] != true){
        header("Location: http://localhost/mmc/admin/login.php");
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

                function view_redirect(a){
                    //alert(a);
                    document.cookie = 'd_view_id='+a;
                    window.location = "https://betterfuturesolutions.com/admin/single-vacancy.php";
                }

                function update_redirect(a){
                    //alert(a);
                    document.cookie = 'd_update_id='+a;
                    window.location = "https://betterfuturesolutions.com/admin/view-vacancy.php";
                }

                function delete_redirect(a){
                    if(confirm('Are you sure?')){
                        document.cookie = 'd_delete_id='+a;
                        window.location = "https://betterfuturesolutions.com/admin/view-vacancy.php";                
                    }else{
                        window.location = "https://betterfuturesolutions.com/admin/view-vacancy.php";
                    }
                    // window.location = "http://communicare.infinityfreeapp.com/a-update-script.php";
                }
        </script>
    </head>

    <body>
        <!-- Begin page -->
        <div class="wrapper">

            
            <!-- ========== Topbar Start ========== -->
            <div class="navbar-custom">
                <div class="topbar container-fluid">
                    <div class="d-flex align-items-center gap-1">

                        <!-- Sidebar Menu Toggle Button -->
                        <button class="mt-2 button-toggle-menu">
                            <i class="ri-menu-line"></i>
                        </button>

                        <!-- Horizontal Menu Toggle Button -->
                        <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </button>

                        <!-- Topbar Brand Logo -->
                        <div class="logo-topbar">
                            <!-- Logo light -->
                            <a href="https://betterfuturesolutions.com/" class="logo-light">
                                <span class="logo-lg">
                                    <img class="mt-1" src="../assets/img/0Logo.png" alt="logo">
                                </span>
                                <span class="logo-sm">
                                    <img class="mt-1" src="../assets/images/0/logo/favicon/favicon.ico" alt="small logo">
                                </span>
                            </a>

                            <!-- Logo Dark -->
                            <a href="https://betterfuturesolutions.com/" class="logo-dark">
                                <span class="logo-lg">
                                    <img class="mt-1" src="../assets/img/0white.png" alt="dark logo">
                                </span>
                                <span class="logo-sm">
                                    <img class="mt-1" src="../assets/img/0Logo.png" alt="small logo">
                                </span>
                            </a>
                        </div>

                        <div class="page-title-right mt-4 d-none d-lg-block" style="position: absolute; right:20px;">
                            <h4>Welcome Admin!</h4>
                        </div>

                    </div>
                </div>
            </div>
            <!-- ========== Topbar End ========== -->
            

            <!-- ========== Left Sidebar Start ========== -->
            <div class="leftside-menu" style="background-color: #14153c">

                <!-- Brand Logo Light -->
                <a href="https://betterfuturesolutions.com/" class="logo logo-light" style="background: #14153c">
                    <span class="logo-lg">
                        <img src="../assets/img/0white.png" style="height:auto; width: 300px; max-width: 100%;" alt="logo">
                    </span>
                    <span class="logo-sm">
                        <img src="../assets/images/0/logo/favicon/favicon.ico" style="margin-left: -10px" alt="small logo">
                    </span>
                </a>

                <!-- Brand Logo Dark -->
                <a href="https://betterfuturesolutions.com/" class="logo logo-dark">
                    <span class="logo-lg">
                        <img src="assets/img/0white.png" alt="dark logo">
                    </span>
                    <span class="logo-sm">
                        <img src="assets/img/0Logo.png" alt="small logo">
                    </span>
                </a>

                <!-- Sidebar -left -->
                <div class="h-100 mt-5" id="leftside-menu-container" data-simplebar>
                    <!--- Sidemenu -->
                    <ul class="side-nav">

                        <!-- <li class="side-nav-title">Main</li> -->

                        <li class="side-nav-item">
                            <a href="add-post.php" class="side-nav-link" style="background: none">
                                <i class="ri-add-circle-line"></i>
                                <span> Add Vacancy </span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="view-vacancy.php" class="side-nav-link" style="background: none">
                                <i class="ri-search-eye-line"></i>
                                <span> View Vacancy </span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="logout.php" class="side-nav-link" style="background: none">
                                <i class="ri-logout-circle-line"></i>
                                <span> Logout </span>
                            </a>
                        </li>

                    </ul>
                    <!--- End Sidemenu -->

                    <div class="clearfix"></div>
                </div>
            </div>
            <!-- ========== Left Sidebar End ========== -->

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
                                    <h2 class="mt-4 text-center text-black">Vacancy</h2>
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
                            <?php
                                $viewid = $_COOKIE['d_view_id'];
                                $sql = "SELECT * FROM vacancy WHERE id=$viewid";
                                $result = mysqli_query($link, $sql);
                                $count = mysqli_num_rows($result);
                            
                                if($count > 0){
                                    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                            
                                        // Fetch currency symbol for the country
                                        $countrySql = "SELECT currencySymbol FROM countries WHERE name = '{$row['country']}'";
                                        $countryResult = mysqli_query($link, $countrySql);
                                        $countryRow = mysqli_fetch_assoc($countryResult);
                                        $currencySymbol = $countryRow['currencySymbol'];
                            
                                        echo '<diV class="form-inputs patient-div my-3" style="background-color:white;border-radius: 25px">
                                                    <a style="color:black; text-decoration:none">
                                                        <div class="p-3">
                                                            <p class="m-2"><b>ID: </b> '.$row["id"].'</p>
                                                            <p class="m-2"><b>Job Title: </b>'.$row["title"].'</p>
                                                            <p class="m-2"><b>Location: </b> '.$row["city"].', '.$row["state"].', '.$row["country"].'</p>
                                                            <p class="m-2"><b>Salary: </b>'.$currencySymbol.' '.$row["fromsalary"].' - '.$currencySymbol.' '.$row["tosalary"].'</p>
                                                            <p class="m-2"><b>Industry: </b>'.$row["industry"].'</p>
                                                            <p class="m-2"><b>About The Company: </b><br><div class="ms-4">'.$row["company"].'</div></p>
                                                            <p class="m-2"><b>About The Position: </b><br><div class="ms-4">'.$row["jdescription"].'</div></p>
                                                            <p class="m-2"><b>Candidate Responsibilites: </b><br><div class="ms-4">'.$row["responsibilities"].'</div></p>
                                                            <p class="m-2"><b>Company Benefits: </b><br><div class="ms-4">'.$row["benefits"].'</div></p>
                                                        </div>
                                                    </a>
                                                </diV>';
                                    }
                                }else{
                                    echo 'No results';
                                }
                            ?>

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