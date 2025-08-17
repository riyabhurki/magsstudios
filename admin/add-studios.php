<?php
// ============== ENHANCED ADD-STUDIO-RECORD.PHP ==============
require_once "./db-creds.php";
session_start();

// Check if owner OR admin is logged in
$is_owner = isset($_SESSION['owner-login']) && $_SESSION['owner-login'] === true;
$is_admin = isset($_SESSION['admin-login']) && $_SESSION['admin-login'] === true;

if (!$is_owner && !$is_admin) {
    header("Location: ./login.php");
    exit();
}

// Determine user type and get details from database
$user_type = $is_admin ? 'admin' : 'owner';
$current_user_details = null;

if ($is_admin) {
    // Fetch admin details from database
    $admin_id = isset($_SESSION['admin-id']) ? $_SESSION['admin-id'] : null;
    
    // If admin-id is not in session, try to get from admin-email or other identifiers
    if (!$admin_id && isset($_SESSION['admin-email'])) {
        $admin_email = mysqli_real_escape_string($link, $_SESSION['admin-email']);
        $find_admin_sql = "SELECT id, name, email, phone FROM users WHERE email = '$admin_email' AND role = 'admin' LIMIT 1";
        $find_admin_result = mysqli_query($link, $find_admin_sql);
        if ($find_admin_result && mysqli_num_rows($find_admin_result) === 1) {
            $admin_data = mysqli_fetch_assoc($find_admin_result);
            $admin_id = $admin_data['id'];
            $_SESSION['admin-id'] = $admin_id; // Store in session for future use
            $current_user_details = $admin_data;
        }
    } else if ($admin_id) {
        $admin_sql = "SELECT id, name, email, phone FROM users WHERE id = '$admin_id' AND role = 'admin' LIMIT 1";
        $admin_result = mysqli_query($link, $admin_sql);
        if ($admin_result && mysqli_num_rows($admin_result) === 1) {
            $current_user_details = mysqli_fetch_assoc($admin_result);
        }
    }
    
} else {
    // Fetch owner details from database
    $owner_id = isset($_SESSION['owner-id']) ? $_SESSION['owner-id'] : null;
    
    // If owner-id is not in session, try to get from owner-email
    if (!$owner_id && isset($_SESSION['owner-email'])) {
        $owner_email = mysqli_real_escape_string($link, $_SESSION['owner-email']);
        $find_owner_sql = "SELECT id, name, email, phone FROM users WHERE email = '$owner_email' AND role = 'owner' LIMIT 1";
        $find_owner_result = mysqli_query($link, $find_owner_sql);
        if ($find_owner_result && mysqli_num_rows($find_owner_result) === 1) {
            $owner_data = mysqli_fetch_assoc($find_owner_result);
            $owner_id = $owner_data['id'];
            $_SESSION['owner-id'] = $owner_id; // Store in session for future use
            $current_user_details = $owner_data;
        }
    } else if ($owner_id) {
        $owner_sql = "SELECT id, name, email, phone FROM users WHERE id = '$owner_id' AND role = 'owner' LIMIT 1";
        $owner_result = mysqli_query($link, $owner_sql);
        if ($owner_result && mysqli_num_rows($owner_result) === 1) {
            $current_user_details = mysqli_fetch_assoc($owner_result);
        }
    }
}

// Use fetched details or fallback values
$current_user_name = $current_user_details ? $current_user_details['name'] : 'Unknown User';
$current_user_email = $current_user_details ? $current_user_details['email'] : 'unknown@example.com';
$current_user_phone = $current_user_details ? $current_user_details['phone'] : 'Not provided';
$current_user_id = $current_user_details ? $current_user_details['id'] : '';

// Get all owners for admin dropdown with additional details
$owners_list = [];
if ($is_admin) {
    $owners_sql = "SELECT id, name, email, phone FROM users WHERE role = 'owner' ORDER BY name ASC";
    $owners_result = mysqli_query($link, $owners_sql);
    if ($owners_result) {
        while ($owner = mysqli_fetch_assoc($owners_result)) {
            $owners_list[] = $owner;
        }
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Determine owner_id based on user type
    if ($is_admin) {
        if (empty($_POST['owner_id'])) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'Please select an owner for this studio.',
                    showConfirmButton: true
                }).then(() => {
                    window.history.back();
                });
            </script>";
            exit();
        }
        $owner_id = mysqli_real_escape_string($link, $_POST['owner_id']);
        // Validate that the selected owner exists
        $validate_owner_sql = "SELECT id, name, email, phone FROM users WHERE id = '$owner_id' AND role = 'owner' LIMIT 1";
        $validate_result = mysqli_query($link, $validate_owner_sql);
        if (!$validate_result || mysqli_num_rows($validate_result) !== 1) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Selection',
                    text: 'The selected owner is invalid. Please try again.',
                    showConfirmButton: true
                }).then(() => {
                    window.history.back();
                });
            </script>";
            exit();
        }
        $selected_owner = mysqli_fetch_assoc($validate_result);
    } else {
        // For owners, use their own ID
        $owner_id = $current_user_id; // Use the current logged-in owner's ID
        if (empty($owner_id)) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Session Error',
                    text: 'Owner session expired. Please log in again.',
                    showConfirmButton: true
                }).then(() => {
                    window.location.href='./login.php';
                });
            </script>";
            exit();
        }
        // Validate owner exists in database
        $validate_owner_sql = "SELECT id, name, email, phone FROM users WHERE id = '$owner_id' AND role = 'owner' LIMIT 1";
        $validate_result = mysqli_query($link, $validate_owner_sql);
        if (!$validate_result || mysqli_num_rows($validate_result) !== 1) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Session Error',
                    text: 'Invalid owner session. Please log in again.',
                    showConfirmButton: true
                }).then(() => {
                    window.location.href='./login.php';
                });
            </script>";
            exit();
        }
        $current_owner = mysqli_fetch_assoc($validate_result);
    }

    // Handle media file uploads
    $uploaded_media = [];
    $upload_directory = "./uploads/studios/";

    // Create upload directory if it doesn't exist
    if (!file_exists($upload_directory)) {
        mkdir($upload_directory, 0755, true);
    }

    if (isset($_FILES['media_files']) && !empty($_FILES['media_files']['name'][0])) {
        $total_files = count($_FILES['media_files']['name']);

        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['media_files']['error'][$i] == 0) {
                $file_name = $_FILES['media_files']['name'][$i];
                $file_tmp = $_FILES['media_files']['tmp_name'][$i];
                $file_size = $_FILES['media_files']['size'][$i];
                $file_type = $_FILES['media_files']['type'][$i];

                // Get file extension
                $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Define allowed file types
                $allowed_image_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $allowed_video_types = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
                $allowed_types = array_merge($allowed_image_types, $allowed_video_types);

                // Check if file type is allowed
                if (in_array($file_extension, $allowed_types)) {
                    // Generate unique file name
                    $unique_name = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file_name);
                    $upload_path = $upload_directory . $unique_name;

                    // Check file size (max 50MB)
                    if ($file_size <= 50 * 1024 * 1024) {
                        if (move_uploaded_file($file_tmp, $upload_path)) {
                            $uploaded_media[] = [
                                'filename' => $unique_name,
                                'original_name' => $file_name,
                                'path' => $upload_path,
                                'type' => in_array($file_extension, $allowed_image_types) ? 'image' : 'video',
                                'size' => $file_size
                            ];
                        }
                    } else {
                        echo "<script>
                            Swal.fire({
                                icon: 'error',
                                title: 'File Too Large',
                                text: 'File " . addslashes($file_name) . " is too large. Maximum size is 50MB.',
                                showConfirmButton: true
                            }).then(() => {
                                window.history.back();
                            });
                        </script>";
                        exit();
                    }
                } else {
                    echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid File Type',
                            text: 'File type not allowed for " . addslashes($file_name) . ". Allowed types: " . implode(', ', $allowed_types) . "',
                            showConfirmButton: true
                        }).then(() => {
                            window.history.back();
                        });
                    </script>";
                    exit();
                }
            }
        }
    }

    // Separate images and videos
    $photo_urls = [];
    $video_urls = [];

    foreach ($uploaded_media as $media) {
        if ($media['type'] === 'image') {
            $photo_urls[] = $media['path'];
        } else {
            $video_urls[] = $media['path'];
        }
    }

    // Convert arrays to JSON for database storage
    $photo_urls_json = json_encode($photo_urls);
    $video_urls_json = json_encode($video_urls);

    // Get all other form data with validation
    $company_name = mysqli_real_escape_string($link, $_POST['company_name'] ?? '');
    $studio_name = mysqli_real_escape_string($link, $_POST['studio_name'] ?? '');
    $address_line1 = mysqli_real_escape_string($link, $_POST['address_line1'] ?? '');
    $address_line2 = mysqli_real_escape_string($link, $_POST['address_line2'] ?? '');
    $city = mysqli_real_escape_string($link, $_POST['city'] ?? '');
    $state = mysqli_real_escape_string($link, $_POST['state'] ?? '');
    $country = mysqli_real_escape_string($link, $_POST['country'] ?? '');
    $postal_code = mysqli_real_escape_string($link, $_POST['postal_code'] ?? '');
    
    // Handle latitude and longitude properly - set to NULL if empty
    $latitude = !empty($_POST['latitude']) && is_numeric($_POST['latitude']) ? mysqli_real_escape_string($link, $_POST['latitude']) : NULL;
    $longitude = !empty($_POST['longitude']) && is_numeric($_POST['longitude']) ? mysqli_real_escape_string($link, $_POST['longitude']) : NULL;
    
    // Handle other numeric fields properly
    $area_sqft = !empty($_POST['area_sqft']) && is_numeric($_POST['area_sqft']) ? mysqli_real_escape_string($link, $_POST['area_sqft']) : NULL;
    $ceiling_height_ft = !empty($_POST['ceiling_height_ft']) && is_numeric($_POST['ceiling_height_ft']) ? mysqli_real_escape_string($link, $_POST['ceiling_height_ft']) : NULL;
    
    $features = mysqli_real_escape_string($link, $_POST['features'] ?? '');
    $rooms_details = mysqli_real_escape_string($link, $_POST['rooms_details'] ?? '');
    $pricing_details = mysqli_real_escape_string($link, $_POST['pricing_details'] ?? '');
    $addons_details = mysqli_real_escape_string($link, $_POST['addons_details'] ?? '');
    $terms_conditions = mysqli_real_escape_string($link, $_POST['terms_conditions'] ?? '');
    $availability_criteria = mysqli_real_escape_string($link, $_POST['availability_criteria'] ?? '');
    $time_slot_options = mysqli_real_escape_string($link, $_POST['time_slot_options'] ?? '');
    $default_timings = mysqli_real_escape_string($link, $_POST['default_timings'] ?? '');
    $exceptions = mysqli_real_escape_string($link, $_POST['exceptions'] ?? '');
    $created_at = date("Y-m-d H:i:s");

    // Validate required fields
    if (empty($company_name) || empty($studio_name)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Required Fields Missing',
                text: 'Company name and Studio name are required fields.',
                showConfirmButton: true
            }).then(() => {
                window.history.back();
            });
        </script>";
        exit();
    }

    // Build SQL query with proper NULL handling for numeric fields
    $sql = "INSERT INTO studios (
        owner_id, company_name, studio_name, photo_urls, video_urls, address_line1, address_line2, city, state, country, postal_code,
        latitude, longitude, area_sqft, ceiling_height_ft, features, rooms_details, pricing_details, addons_details, terms_conditions,
        availability_criteria, time_slot_options, default_timings, exceptions, created_at
    ) VALUES (
        '$owner_id', '$company_name', '$studio_name', '$photo_urls_json', '$video_urls_json', '$address_line1', '$address_line2', '$city', '$state', '$country', '$postal_code',
        " . ($latitude !== NULL ? "'$latitude'" : "NULL") . ", " . ($longitude !== NULL ? "'$longitude'" : "NULL") . ", " . ($area_sqft !== NULL ? "'$area_sqft'" : "NULL") . ", " . ($ceiling_height_ft !== NULL ? "'$ceiling_height_ft'" : "NULL") . ", 
        '$features', '$rooms_details', '$pricing_details', '$addons_details', '$terms_conditions',
        '$availability_criteria', '$time_slot_options', '$default_timings', '$exceptions', '$created_at'
    )";

    if (mysqli_query($link, $sql)) {
        // Get the ID of the newly inserted studio record
        $new_studio_id = mysqli_insert_id($link);

        $success_message = $is_admin ?
            "Studio record created successfully for " . ($selected_owner['name'] ?? 'Selected Owner') . "!" :
            "Studio record created successfully!";

        echo '<script>
            Swal.fire({
                icon: "success",
                title: "Success!",
                text: "' . addslashes($success_message) . '",
                showConfirmButton: true
            }).then(() => {
                window.location.href = "./single-studio-record.php?id=' . $new_studio_id . '";
            });
        </script>';
        exit();
    } else {
        $error_message = mysqli_error($link);
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Database Error',
                text: 'Failed to create studio record. Please try again.',
                showConfirmButton: true
            }).then(() => {
                window.history.back();
            });
        </script>";
        exit();
    }
}

// Safe function to output HTML attributes
function safe_html($value) {
    return $value ? htmlspecialchars($value) : '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Studio | <?= ucfirst($user_type); ?> Dashboard</title>
    
    <!-- CSS Files -->
    <link href="assets/css/app.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- TinyMCE -->
    <script src="assets/js/tinymce/tinymce.min.js"></script>
    
    <style>
        .user-info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 15px;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .user-info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
        }

        .user-info-card .card-body {
            position: relative;
            z-index: 2;
        }

        .owner-selection-card {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            border: none;
            border-radius: 15px;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .section-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 2rem;
        }

        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .section-header {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
            margin: -1.5rem -1.5rem 1.5rem -1.5rem;
        }

        .section-header h5 {
            margin: 0;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .section-header i {
            font-size: 1.3rem;
            margin-right: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #74b9ff;
            box-shadow: 0 0 0 0.2rem rgba(116, 185, 255, 0.25);
            transform: translateY(-2px);
        }

        .form-label {
            font-weight: 600;
            color: #2d3436;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .media-upload-container {
            border: 3px dashed #74b9ff;
            border-radius: 15px;
            padding: 3rem 2rem;
            text-align: center;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f4fd 100%);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .media-upload-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(116, 185, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .media-upload-container:hover::before {
            transform: translateX(100%);
        }

        .media-upload-container:hover {
            border-color: #0984e3;
            background: linear-gradient(135deg, #e8f4fd 0%, #d1ecf1 100%);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(116, 185, 255, 0.3);
        }

        .media-upload-container.dragover {
            border-color: #0984e3;
            background: linear-gradient(135deg, #d1ecf1 0%, #b8e6ff 100%);
            transform: scale(1.02);
        }

        .file-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .preview-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: #f8f9fa;
            transition: transform 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .preview-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .preview-item img,
        .preview-item video {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
        }

        .remove-btn:hover {
            background: linear-gradient(135deg, #d63031 0%, #b71c1c 100%);
            transform: scale(1.1);
        }

        .upload-icon {
            font-size: 4rem;
            color: #74b9ff;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .btn-submit {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
            border: none;
            border-radius: 25px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 184, 148, 0.4);
            background: linear-gradient(135deg, #00a085 0%, #00b894 100%);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #636e72 0%, #2d3436 100%);
            border: none;
            border-radius: 25px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(99, 110, 114, 0.3);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 110, 114, 0.4);
            background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        }

        .form-floating {
            position: relative;
        }

        .floating-label {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            background: white;
            padding: 0 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control:focus + .floating-label,
        .form-control:not(:placeholder-shown) + .floating-label {
            top: 0;
            font-size: 0.8rem;
            color: #74b9ff;
            font-weight: 600;
        }

        .progress-bar {
            background: linear-gradient(90deg, #74b9ff 0%, #0984e3 100%);
            height: 4px;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .floating-shapes::before,
        .floating-shapes::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-shapes::before {
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }

        .floating-shapes::after {
            top: 60%;
            right: 20%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @media (max-width: 768px) {
            .section-header {
                padding: 1rem;
                margin: -1rem -1rem 1rem -1rem;
            }
            
            .media-upload-container {
                padding: 2rem 1rem;
            }
            
            .btn-submit, .btn-secondary {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .file-preview {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }
        }
    </style>

    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: 'textarea.rich-editor',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            menubar: false,
            statusbar: false,
            height: 250,
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; }'
        });
    </script>
</head>

<body>
    <div class="wrapper">
        <?php include "./header.php"; ?>

        <div class="content-page">
            <div class="content container-fluid">
                <!-- Page Title -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="page-title mb-0">
                                    <i class="ri-add-circle-line me-2"></i>
                                    Add New Studio
                                </h2>
                                <p class="text-muted mt-1">Create a new studio record in the system</p>
                            </div>
                            <div class="page-title-right">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="<?= $is_admin ? './admin-dashboard.php' : './owner-dashboard.php'; ?>">
                                                <i class="ri-dashboard-line me-1"></i>Dashboard
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active">Add Studio</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Information Card -->
                <div class="row mb-4 animate-fade-in">
                    <div class="col-12">
                        <div class="card user-info-card">
                            <div class="floating-shapes"></div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4 class="mb-2">
                                            <i class="<?= $is_admin ? 'ri-shield-user-line' : 'ri-user-line'; ?> me-2"></i>
                                            Logged in as: <?= ucfirst($user_type); ?>
                                        </h4>
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <strong>Name:</strong> <?= safe_html($current_user_name); ?>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong>Email:</strong> <?= safe_html($current_user_email); ?>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong>Phone:</strong> <?= safe_html($current_user_phone); ?>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong>ID:</strong> <?= safe_html($current_user_id); ?>
                                            </div>
                                        </div>
                                        <?php if (!$is_admin): ?>
                                            <small class="opacity-75 mt-2 d-block">
                                                <i class="ri-information-line me-1"></i>
                                                This studio will be registered under your account
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <div class="user-avatar">
                                            <i class="<?= $is_admin ? 'ri-admin-line' : 'ri-store-line'; ?>" style="font-size: 4rem; opacity: 0.3;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Owner Selection Card (Admin Only) -->
                <?php if ($is_admin): ?>
                    <div class="row mb-4 animate-fade-in">
                        <div class="col-12">
                            <div class="card owner-selection-card">
                                <div class="card-body">
                                    <h4 class="mb-3">
                                        <i class="ri-user-settings-line me-2"></i>
                                        Owner Selection
                                    </h4>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <select name="owner_id" id="owner_id" class="form-select" required onchange="updateOwnerInfo()">
                                                <option value="">-- Select Owner --</option>
                                                <?php foreach ($owners_list as $owner): ?>
                                                    <option value="<?= safe_html($owner['id']); ?>" 
                                                            data-name="<?= safe_html($owner['name']); ?>"
                                                            data-email="<?= safe_html($owner['email']); ?>"
                                                            data-phone="<?= safe_html($owner['phone']); ?>">
                                                        <?= safe_html($owner['name']); ?> (ID: <?= safe_html($owner['id']); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="text-white-50 mt-2 d-block">
                                                <i class="ri-information-line me-1"></i>
                                                Select the owner for whom you want to create this studio
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <!-- Selected Owner Info Display -->
                                    <div id="selected-owner-info" class="mt-4 p-3 rounded" style="background: rgba(255,255,255,0.1); display: none;">
                                        <div id="owner-info-display"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Main Form -->
                <form method="POST" action="" enctype="multipart/form-data" id="studio-form">
                    <?php if ($is_admin): ?>
                        <input type="hidden" id="hidden_owner_id" name="owner_id" value="">
                    <?php endif; ?>

                    <!-- Basic Information Section -->
                    <div class="row animate-fade-in">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body">
                                    <div class="section-header">
                                        <h5><i class="ri-building-line"></i>Basic Studio Information</h5>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-building-2-line me-1"></i>Company Name *
                                            </label>
                                            <input type="text" class="form-control" name="company_name" 
                                                   placeholder="Enter company name" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-store-line me-1"></i>Studio Name *
                                            </label>
                                            <input type="text" class="form-control" name="studio_name" 
                                                   placeholder="Enter studio name" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-ruler-line me-1"></i>Area (sq ft)
                                            </label>
                                            <input type="number" step="0.01" class="form-control" name="area_sqft" 
                                                   placeholder="Enter area in square feet">
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-expand-up-down-line me-1"></i>Ceiling Height (ft)
                                            </label>
                                            <input type="number" step="0.01" class="form-control" name="ceiling_height_ft" 
                                                   placeholder="Enter ceiling height in feet">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Media Upload Section -->
                    <div class="row animate-fade-in">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body">
                                    <div class="section-header">
                                        <h5><i class="ri-image-line"></i>Studio Media</h5>
                                    </div>
                                    
                                    <!-- Hidden file input -->
                                    <input type="file" id="media_files" name="media_files[]" multiple
                                        accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,video/mp4,video/avi,video/mov,video/wmv,video/webm"
                                        style="display: none;" onchange="handleFileSelect(this)">

                                    <!-- Upload Area -->
                                    <div class="media-upload-container"
                                        onclick="document.getElementById('media_files').click();"
                                        ondragover="handleDragOver(event)"
                                        ondragleave="handleDragLeave(event)"
                                        ondrop="handleDrop(event)">
                                        <i class="ri-upload-cloud-2-line upload-icon"></i>
                                        <h4 class="mb-3">Drag & Drop or Click to Upload</h4>
                                        <p class="mb-3">Upload images and videos for your studio</p>
                                        <div class="text-muted">
                                            <small>
                                                <strong>Supported formats:</strong> JPG, PNG, GIF, WebP, MP4, AVI, MOV, WMV, WebM<br>
                                                <strong>Maximum file size:</strong> 50MB per file
                                            </small>
                                        </div>
                                    </div>

                                    <!-- File preview area -->
                                    <div class="file-preview" id="file-preview"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information Section -->
                    <div class="row animate-fade-in">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body">
                                    <div class="section-header">
                                        <h5><i class="ri-map-pin-line"></i>Address Information</h5>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-road-map-line me-1"></i>Address Line 1
                                            </label>
                                            <input type="text" class="form-control" name="address_line1" 
                                                   placeholder="Enter address line 1">
                                        </div>
                                        
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">
                                                <i class="ri-road-map-line me-1"></i>Address Line 2
                                            </label>
                                            <input type="text" class="form-control" name="address_line2" 
                                                   placeholder="Enter address line 2">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-building-line me-1"></i>City
                                            </label>
                                            <input type="text" class="form-control" name="city" 
                                                   placeholder="Enter city">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-map-line me-1"></i>State
                                            </label>
                                            <input type="text" class="form-control" name="state" 
                                                   placeholder="Enter state">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-global-line me-1"></i>Country
                                            </label>
                                            <input type="text" class="form-control" name="country" 
                                                   placeholder="Enter country">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-mail-line me-1"></i>Postal Code
                                            </label>
                                            <input type="text" class="form-control" name="postal_code" 
                                                   placeholder="Enter postal code">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-map-pin-2-line me-1"></i>Latitude
                                            </label>
                                            <input type="number" step="any" class="form-control" name="latitude" 
                                                   placeholder="Enter latitude">
                                        </div>
                                        
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">
                                                <i class="ri-map-pin-2-line me-1"></i>Longitude
                                            </label>
                                            <input type="number" step="any" class="form-control" name="longitude" 
                                                   placeholder="Enter longitude">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Studio Details Section -->
                    <div class="row animate-fade-in">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body">
                                    <div class="section-header">
                                        <h5><i class="ri-settings-line"></i>Studio Details</h5>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-star-line me-1"></i>Features
                                            </label>
                                            <textarea class="form-control rich-editor" name="features" 
                                                      placeholder="List studio features (JSON format recommended)"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: ["wifi", "lighting", "green_screen", "sound_system"]
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-home-line me-1"></i>Rooms Details
                                            </label>
                                            <textarea class="form-control rich-editor" name="rooms_details" 
                                                      placeholder="Describe room details (JSON format recommended)"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: [{"name":"Main Hall","area_sqft":500,"capacity":50}]
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-money-dollar-circle-line me-1"></i>Pricing Details
                                            </label>
                                            <textarea class="form-control rich-editor" name="pricing_details" 
                                                      placeholder="Enter pricing information (JSON format recommended)"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: {"hourly_rate":100.00,"daily_rate":800.00}
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-add-box-line me-1"></i>Add-ons Details
                                            </label>
                                            <textarea class="form-control rich-editor" name="addons_details" 
                                                      placeholder="List available add-ons (JSON format recommended)"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: [{"name":"Lighting Kit","description":"Basic lighting setup","price":20.00}]
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-article-line me-1"></i>Terms & Conditions
                                            </label>
                                            <textarea class="form-control rich-editor" name="terms_conditions" 
                                                      placeholder="Enter terms and conditions for studio usage"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Availability Settings Section -->
                    <div class="row animate-fade-in">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body">
                                    <div class="section-header">
                                        <h5><i class="ri-calendar-line"></i>Availability Settings</h5>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-checkbox-line me-1"></i>Availability Criteria
                                            </label>
                                            <textarea class="form-control rich-editor" name="availability_criteria" 
                                                      placeholder="Set availability rules"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: max_bookings_per_day=5
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-time-line me-1"></i>Time Slot Options
                                            </label>
                                            <textarea class="form-control rich-editor" name="time_slot_options" 
                                                      placeholder="Define available time slot durations"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: [{"duration":"2h"},{"duration":"4h"}]
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-calendar-2-line me-1"></i>Default Timings
                                            </label>
                                            <textarea class="form-control rich-editor" name="default_timings" 
                                                      placeholder="Set default operating hours by weekday"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: {"0":[["09:00","18:00"]],"1":[["09:00","18:00"]]} (0=Sunday, 1=Monday, etc.)
                                            </small>
                                        </div>
                                        
                                        <div class="col-12 mb-4">
                                            <label class="form-label">
                                                <i class="ri-calendar-event-line me-1"></i>Exceptions
                                            </label>
                                            <textarea class="form-control rich-editor" name="exceptions" 
                                                      placeholder="Set date-specific exceptions"></textarea>
                                            <small class="text-muted mt-1">
                                                Example: [{"date":"2025-06-15","is_open":false}]
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-body text-center">
                                    <button type="submit" class="btn btn-success btn-submit me-3">
                                        <i class="ri-save-line me-2"></i>Create Studio
                                    </button>
                                    <a href="<?= $is_admin ? './admin-dashboard.php' : './owner-dashboard.php'; ?>" 
                                       class="btn btn-secondary">
                                        <i class="ri-arrow-left-line me-2"></i>Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>

            <!-- Footer -->
            <footer class="footer text-center py-3">
                <div class="container-fluid">
                    <p class="mb-0">&copy; <?php echo date("Y"); ?> Mags Studios - Developed by 
                        <strong><a href="https://digimag.co.in" target="_blank" class="text-decoration-none">DigiMAG</a></strong>
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <!-- JavaScript Files -->
    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Initialize variables
        let uploadedFiles = [];

        // Function to update owner info display when admin selects an owner
        function updateOwnerInfo() {
            const ownerSelect = document.getElementById('owner_id');
            const hiddenInput = document.getElementById('hidden_owner_id');
            const ownerInfoDisplay = document.getElementById('owner-info-display');
            const ownerInfoContainer = document.getElementById('selected-owner-info');

            if (ownerSelect && ownerInfoDisplay && ownerInfoContainer) {
                const selectedOption = ownerSelect.options[ownerSelect.selectedIndex];
                
                if (selectedOption.value) {
                    const ownerName = selectedOption.getAttribute('data-name');
                    const ownerEmail = selectedOption.getAttribute('data-email');
                    const ownerPhone = selectedOption.getAttribute('data-phone') || 'Not provided';

                    // Update hidden input
                    if (hiddenInput) {
                        hiddenInput.value = selectedOption.value;
                    }

                    ownerInfoDisplay.innerHTML = `
                        <h5 class="text-white mb-2">
                            <i class="ri-user-check-line me-2"></i>Selected Owner Information
                        </h5>
                        <div class="row text-white-50">
                            <div class="col-md-6 mb-2"><strong>Name:</strong> ${ownerName}</div>
                            <div class="col-md-6 mb-2"><strong>Email:</strong> ${ownerEmail}</div>
                            <div class="col-md-6 mb-2"><strong>Phone:</strong> ${ownerPhone}</div>
                            <div class="col-md-6 mb-2"><strong>ID:</strong> ${selectedOption.value}</div>
                        </div>
                        <small class="text-white-50 mt-2 d-block">
                            <i class="ri-information-line me-1"></i>
                            This studio will be registered under this owner's account
                        </small>
                    `;
                    
                    ownerInfoContainer.style.display = 'block';
                    ownerInfoContainer.classList.add('animate-fade-in');
                } else {
                    ownerInfoContainer.style.display = 'none';
                    if (hiddenInput) {
                        hiddenInput.value = '';
                    }
                }
            }
        }

        // File upload functionality
        function handleFileSelect(input) {
            const files = Array.from(input.files);
            uploadedFiles = files;
            updatePreview();
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            const container = document.querySelector('.media-upload-container');
            if (container) {
                container.classList.add('dragover');
            }
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            const container = document.querySelector('.media-upload-container');
            if (container) {
                container.classList.remove('dragover');
            }
        }

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const container = document.querySelector('.media-upload-container');
            if (container) {
                container.classList.remove('dragover');
            }
            
            const files = Array.from(e.dataTransfer.files);
            uploadedFiles = [...uploadedFiles, ...files];
            updatePreview();
            updateFileInput();
        }

        function removeFile(index) {
            uploadedFiles.splice(index, 1);
            updatePreview();
            updateFileInput();
        }

        function updateFileInput() {
            const fileInput = document.getElementById('media_files');
            if (!fileInput || !uploadedFiles.length) return;
            
            try {
                const dataTransfer = new DataTransfer();
                uploadedFiles.forEach(file => {
                    dataTransfer.items.add(file);
                });
                fileInput.files = dataTransfer.files;
            } catch (e) {
                console.log('DataTransfer not supported');
            }
        }

        function updatePreview() {
            const previewContainer = document.getElementById('file-preview');
            if (!previewContainer) return;
            
            previewContainer.innerHTML = '';

            if (uploadedFiles.length === 0) {
                return;
            }

            uploadedFiles.forEach((file, index) => {
                const previewItem = document.createElement('div');
                previewItem.classList.add('preview-item');

                let mediaElement;
                if (file.type.startsWith('image/')) {
                    mediaElement = document.createElement('img');
                    mediaElement.src = URL.createObjectURL(file);
                    mediaElement.onload = function() {
                        URL.revokeObjectURL(this.src);
                    };
                } else if (file.type.startsWith('video/')) {
                    mediaElement = document.createElement('video');
                    mediaElement.src = URL.createObjectURL(file);
                    mediaElement.controls = false;
                    mediaElement.muted = true;
                } else {
                    mediaElement = document.createElement('div');
                    mediaElement.innerHTML = '<i class="ri-file-line" style="font-size: 2rem; color: #6c757d;"></i>';
                    mediaElement.style.cssText = 'display: flex; align-items: center; justify-content: center; height: 120px;';
                }

                const removeBtn = document.createElement('button');
                removeBtn.classList.add('remove-btn');
                removeBtn.innerHTML = '<i class="ri-close-line"></i>';
                removeBtn.onclick = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    removeFile(index);
                };

                // File info overlay
                const fileInfo = document.createElement('div');
                fileInfo.classList.add('position-absolute', 'bottom-0', 'start-0', 'end-0', 'p-2', 'text-white', 'small');
                fileInfo.style.background = 'linear-gradient(transparent, rgba(0,0,0,0.7))';
                fileInfo.innerHTML = `
                    <div class="text-truncate">${file.name}</div>
                    <div>${(file.size / 1024 / 1024).toFixed(1)} MB</div>
                `;

                previewItem.appendChild(mediaElement);
                previewItem.appendChild(removeBtn);
                previewItem.appendChild(fileInfo);
                previewContainer.appendChild(previewItem);
            });
        }

        // Form validation
        document.getElementById('studio-form').addEventListener('submit', function(e) {
            const companyName = document.querySelector('input[name="company_name"]').value.trim();
            const studioName = document.querySelector('input[name="studio_name"]').value.trim();
            
            if (!companyName || !studioName) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Required Fields Missing',
                    text: 'Company Name and Studio Name are required fields.',
                    showConfirmButton: true
                });
                return false;
            }

            // If admin, check if owner is selected
            const ownerSelect = document.getElementById('owner_id');
            if (ownerSelect && !ownerSelect.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Owner Selection Required',
                    text: 'Please select an owner for this studio.',
                    showConfirmButton: true
                });
                return false;
            }

            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="ri-loader-2-line me-2"></i>Creating Studio...';

            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 5000);

            return true;
        });

        // Animate cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe all section cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.section-card, .user-info-card, .owner-selection-card');
            cards.forEach(card => {
                observer.observe(card);
            });

            // Initialize tooltips if available
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            console.log('Enhanced Add Studio form loaded successfully');
            console.log('User Type: <?= $user_type; ?>');
            console.log('User ID: <?= $current_user_id; ?>');
        });

        // Add some interactive effects
        document.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Smooth scroll to error fields
        function scrollToElement(element) {
            element.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Enhanced file validation
        function validateFile(file) {
            const maxSize = 50 * 1024 * 1024; // 50MB
            const allowedTypes = [
                'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp',
                'video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'
            ];

            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: `File "${file.name}" has an invalid format. Please upload only images (JPG, PNG, GIF, WebP) or videos (MP4, AVI, MOV, WMV, WebM).`,
                    showConfirmButton: true
                });
                return false;
            }

            if (file.size > maxSize) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: `File "${file.name}" is too large. Maximum file size is 50MB.`,
                    showConfirmButton: true
                });
                return false;
            }

            return true;
        }

        // Progress bar animation for form completion
        function updateFormProgress() {
            const requiredFields = document.querySelectorAll('input[required], select[required]');
            const filledFields = Array.from(requiredFields).filter(field => field.value.trim() !== '');
            const progress = (filledFields.length / requiredFields.length) * 100;
            
            // You can add a progress bar element if needed
            console.log(`Form completion: ${progress.toFixed(0)}%`);
        }

        // Add event listeners for form progress tracking
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', updateFormProgress);
            field.addEventListener('change', updateFormProgress);
        });

        // Initialize form progress on load
        setTimeout(updateFormProgress, 500);
    </script>

    <!-- SweetAlert2 Integration -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?= addslashes($_SESSION['success_message']); ?>',
                showConfirmButton: true,
                timer: 3000
            });
        </script>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?= addslashes($_SESSION['error_message']); ?>',
                showConfirmButton: true
            });
        </script>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

</body>
</html>