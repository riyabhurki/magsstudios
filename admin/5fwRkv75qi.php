<?php 
	require_once "./db-creds.php"; 
	session_start();	

    error_reporting(E_ALL ^ E_WARNING | E_PARSE);
	$username = $password = '';

    if($_SESSION['admin-login'] != NULL){
        header("Location: https://betterfuturesolutions.com/admin/add-post.php");  
    }       

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST['uname'];
        $password = $_POST['password'];

        $sql = "select * from admin_creds where uname = '$username' and password = '$password'";  
        $result = mysqli_query($link, $sql);  
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
        $count = mysqli_num_rows($result); 

        if($count == 1){
            $_SESSION['admin-login'] = true;
            $_SESSION['doctor-login'] = false;
            $_SESSION['nurse-login'] = false;
            $_SESSION['caretaker-login'] = false;
            header("Location: https://betterfuturesolutions.com/admin/view-vacancy.php");  
            exit();
        }  
        else{  
            echo "<script>alert('Invalid username or password')</script>";
        } 
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Admin Dashboard">
    <meta name="description" content="Mags Studios">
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
</head>
<body style="background-image: url('./assets/images/0utility/login-bg.jpg'); background-repeat:no-repeat; background-size: cover">
    <!-- <header>
        <nav>
            <a href="../index.php"><img src="../assets/images/0logo/white.png" style="margin: 20px; width: 300px; height: 58px"/></a>
        </nav>
    </header> -->

    <main>
        <div class="row">
            <div class="col-lg-5"></div>
            <div class="col-lg-4 my-2">
                <div class="p-4">
                    <a href="../index.php"><img src="../assets/img/0Logo.png" class="mx-4 mt-5" style="width: 350px; height: 68px"/></a>
                    <h2 class="mt-4 mb-3">Sign In</h2>
                    <p class="text-muted mb-3">Enter your username and password to access account.
                    </p>

                    <!-- form -->
                    <form action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>' method="POST">
                        <div class="mb-3">
                            <label for="uname" class="form-label">Username</label>
                            <input class="rounded-pill form-control" name="uname" type="text" id="uname" required=""
                                placeholder="Enter your username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input class="rounded-pill form-control" name="password" type="password" required="" id="password"
                                placeholder="Enter your password">
                        </div>
                        <div class="mb-0 mx-5 text-start">
                            <button class="rounded-pill btn btn-soft-primary w-100" type="submit"><i
                                    class="ri-login-circle-fill me-1"></i> <span class="fw-bold">Log
                                    In</span> </button>
                        </div>
                    </form>
                    <!-- end form-->
                </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </main>

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Daterangepicker js -->
    <script src="assets/vendor/daterangepicker/moment.min.js"></script>
    <script src="assets/vendor/daterangepicker/daterangepicker.js"></script>

    <!-- Apex Charts js -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>

    <!-- Vector Map js -->
    <script src="assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

    <!-- Dashboard App js -->
    <script src="assets/js/pages/dashboard.js"></script>


    <!-- App js -->
    <script src="assets/js/app.min.js"></script>
</body>



</html>