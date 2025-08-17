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
        <meta name="description" content="Mags Studios">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Mags Studios</title>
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
                    window.location = "https://betterfuturesolutions.com/admin/update-script.php";
                }

                function delete_redirect(a){
                    if(confirm('Are you sure?')){
                        sessionStorage.setItem("deleteID", a);
                        document.cookie = 'd_delete_id='+a;
                        window.location = "https://betterfuturesolutions.com/admin/delete-script.php";                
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
                                    <h2 class="mt-4 text-center text-black">View Vacancies</h2>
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
                            <!-- <div class="mb-3 form-inputs p-3">
                                <input type="text" class="form-control rounded-pill" id="patient-name" placeholder="Search Vacancies">
                            </div> -->
                                
<?php

    $sql = 'SELECT * FROM vacancy ORDER BY id';
    $result = mysqli_query($link, $sql);
    $count = mysqli_num_rows($result);
    
    if($count > 0){
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){

            // Fetch currency symbol for the country
            $countrySql = "SELECT currencySymbol FROM countries WHERE name = '{$row['country']}'";
            $countryResult = mysqli_query($link, $countrySql);
            $countryRow = mysqli_fetch_assoc($countryResult);
            $currencySymbol = $countryRow['currencySymbol'];

            echo '<div class="form-inputs patient-div my-3" style="background-color:white;border-radius: 25px">
                        <div class="p-3 pb-1 row">
                            <div class="col-7"><p class="m-0">'.$row['title'].'</p></div>
                            <div class="col-5"><p class="m-0 float-start">Salary: '.$currencySymbol.' '.$row['fromsalary'].' - '.$currencySymbol.' '.$row['tosalary'].'</p></div>
                        </div>
                        <div class="px-3 pb-2 pt-0 row">
                            <div class="col-7"><p class="m-0">Location: '.$row["city"].', '.$row["state"].', '.$row["country"].'</p></div>
                            <div class="col-5"><p class="m-0 float-start">Industry: '.$row['industry'].'</p></div>
                        </div>
                        <div class="pb-2 row" style="text-align:center">
                            <div class="col-4"><button style="background-color:white; border:none;" onclick="view_redirect('.$row['id'].')">View</button></div>
                            <div class="col-4"><button style="background-color:white; border:none;" onclick="update_redirect('.$row['id'].')">Update</button></div>
                            <div class="col-4"><button style="background-color:white; border:none;" onclick="delete_redirect('.$row['id'].')">Delete</button></div>
                        </div>
                </div>';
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