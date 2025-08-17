<?php
require_once "./db-creds.php";
session_start();

// Check if user is logged in (admin OR owner)
$is_admin = isset($_SESSION['admin-login']) && $_SESSION['admin-login'] === true;
$is_owner = isset($_SESSION['owner-login']) && $_SESSION['owner-login'] === true;

if (!$is_admin && !$is_owner) {
    header("Location: ./login.php");
    exit();
}

// Get user details
$user_type = $is_admin ? 'admin' : 'owner';
$current_user_id = $is_admin ? $_SESSION['admin-id'] : $_SESSION['owner-id'];

// Get studio ID from URL
$studio_id = $_GET['id'] ?? null;

if (!$studio_id || !is_numeric($studio_id)) {
    echo "<script>
            alert('Error: No valid Studio ID provided.');
            window.location.replace('./view-all-studios.php');
          </script>";
    exit;
}

$studio_id = intval($studio_id);

// Fetch existing studio data
if ($is_admin) {
    // Admin can edit any studio
    $fetchQuery = "SELECT s.*, u.name as owner_name, u.email as owner_email 
                   FROM studios s 
                   LEFT JOIN users u ON s.owner_id = u.id 
                   WHERE s.id = ?";
    $fetchStmt = $link->prepare($fetchQuery);
    $fetchStmt->bind_param("i", $studio_id);
} else {
    // Owner can only edit their own studios
    $fetchQuery = "SELECT * FROM studios WHERE id = ? AND owner_id = ?";
    $fetchStmt = $link->prepare($fetchQuery);
    $fetchStmt->bind_param("ii", $studio_id, $current_user_id);
}

$fetchStmt->execute();
$result = $fetchStmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>
            alert('Error: Studio not found or you do not have permission to edit it.');
            window.location.replace('./view-all-studios.php');
          </script>";
    exit;
}

$studio = $result->fetch_assoc();
$fetchStmt->close();

// Handle AJAX requests for media deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete_media') {
    $media_path = $_POST['media_path'] ?? '';
    $media_type = $_POST['media_type'] ?? '';
    
    if ($media_path && $media_type) {
        // Get existing media URLs
        $existing_photos = json_decode($studio['photo_urls'], true) ?? [];
        $existing_videos = json_decode($studio['video_urls'], true) ?? [];
        
        // Remove the media from appropriate array
        if ($media_type === 'image') {
            $existing_photos = array_values(array_filter($existing_photos, function($photo) use ($media_path) {
                return $photo !== $media_path;
            }));
        } else {
            $existing_videos = array_values(array_filter($existing_videos, function($video) use ($media_path) {
                return $video !== $media_path;
            }));
        }
        
        // Update database
        $photo_urls_json = json_encode($existing_photos);
        $video_urls_json = json_encode($existing_videos);
        
        if ($is_admin) {
            $updateQuery = "UPDATE studios SET photo_urls = ?, video_urls = ? WHERE id = ?";
            $updateStmt = $link->prepare($updateQuery);
            $updateStmt->bind_param("ssi", $photo_urls_json, $video_urls_json, $studio_id);
        } else {
            $updateQuery = "UPDATE studios SET photo_urls = ?, video_urls = ? WHERE id = ? AND owner_id = ?";
            $updateStmt = $link->prepare($updateQuery);
            $updateStmt->bind_param("ssii", $photo_urls_json, $video_urls_json, $studio_id, $current_user_id);
        }
        
        if ($updateStmt->execute()) {
            // Try to delete physical file
            if (file_exists($media_path)) {
                unlink($media_path);
            }
            echo json_encode(['status' => 'success', 'message' => 'Media deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
        }
        $updateStmt->close();
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid media path or type']);
        exit;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['action'])) {
    // Get existing media URLs and decode them
    $existing_photo_urls = json_decode($studio['photo_urls'], true) ?? [];
    $existing_video_urls = json_decode($studio['video_urls'], true) ?? [];
    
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
                        echo "<script>alert('File " . $file_name . " is too large. Maximum size is 50MB.'); window.history.back();</script>";
                        exit();
                    }
                } else {
                    echo "<script>alert('File type not allowed for " . $file_name . ". Allowed types: " . implode(', ', $allowed_types) . "'); window.history.back();</script>";
                    exit();
                }
            }
        }
    }

    // Combine existing and new media
    $new_photo_urls = $existing_photo_urls;
    $new_video_urls = $existing_video_urls;
    
    foreach ($uploaded_media as $media) {
        if ($media['type'] === 'image') {
            $new_photo_urls[] = $media['path'];
        } else {
            $new_video_urls[] = $media['path'];
        }
    }

    // Convert arrays to JSON for database storage
    $photo_urls_json = json_encode($new_photo_urls);
    $video_urls_json = json_encode($new_video_urls);

    // Get other form data
    $company_name = $_POST['company_name'];
    $studio_name = $_POST['studio_name'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $postal_code = $_POST['postal_code'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $area_sqft = $_POST['area_sqft'];
    $ceiling_height_ft = $_POST['ceiling_height_ft'];
    $features = $_POST['features'];
    $rooms_details = $_POST['rooms_details'];
    $pricing_details = $_POST['pricing_details'];
    $addons_details = $_POST['addons_details'];
    $terms_conditions = $_POST['terms_conditions'];
    $availability_criteria = $_POST['availability_criteria'];
    $time_slot_options = $_POST['time_slot_options'];
    $default_timings = $_POST['default_timings'];
    $exceptions = $_POST['exceptions'];

    // Update query differs based on user role
    if ($is_admin) {
        // Admin can update any studio
        $updateQuery = "UPDATE studios SET 
            company_name = ?, studio_name = ?, photo_urls = ?, video_urls = ?, 
            address_line1 = ?, address_line2 = ?, city = ?, state = ?, country = ?, postal_code = ?,
            latitude = ?, longitude = ?, area_sqft = ?, ceiling_height_ft = ?, 
            features = ?, rooms_details = ?, pricing_details = ?, addons_details = ?, terms_conditions = ?,
            availability_criteria = ?, time_slot_options = ?, default_timings = ?, exceptions = ?
            WHERE id = ?";

        $updateStmt = $link->prepare($updateQuery);
        $updateStmt->bind_param("sssssssssssssssssssssssi", 
            $company_name, $studio_name, $photo_urls_json, $video_urls_json, 
            $address_line1, $address_line2, $city, $state, $country, $postal_code,
            $latitude, $longitude, $area_sqft, $ceiling_height_ft, 
            $features, $rooms_details, $pricing_details, $addons_details, $terms_conditions,
            $availability_criteria, $time_slot_options, $default_timings, $exceptions,
            $studio_id);
    } else {
        // Owner can only update their own studio
        $updateQuery = "UPDATE studios SET 
            company_name = ?, studio_name = ?, photo_urls = ?, video_urls = ?, 
            address_line1 = ?, address_line2 = ?, city = ?, state = ?, country = ?, postal_code = ?,
            latitude = ?, longitude = ?, area_sqft = ?, ceiling_height_ft = ?, 
            features = ?, rooms_details = ?, pricing_details = ?, addons_details = ?, terms_conditions = ?,
            availability_criteria = ?, time_slot_options = ?, default_timings = ?, exceptions = ?
            WHERE id = ? AND owner_id = ?";

        $updateStmt = $link->prepare($updateQuery);
        $updateStmt->bind_param("sssssssssssssssssssssssii", 
            $company_name, $studio_name, $photo_urls_json, $video_urls_json, 
            $address_line1, $address_line2, $city, $state, $country, $postal_code,
            $latitude, $longitude, $area_sqft, $ceiling_height_ft, 
            $features, $rooms_details, $pricing_details, $addons_details, $terms_conditions,
            $availability_criteria, $time_slot_options, $default_timings, $exceptions,
            $studio_id, $current_user_id);
    }

    if ($updateStmt->execute()) {
        if ($updateStmt->affected_rows > 0 || !empty($uploaded_media)) {
            $success_message = !empty($uploaded_media) ? 
                "Studio record updated successfully with " . count($uploaded_media) . " new media files!" : 
                "Studio record updated successfully!";
            echo '<script>
                    alert("' . $success_message . '");
                    window.location.href="./view-all-studios.php";
                  </script>';
        } else {
            echo '<script>
                    alert("Changes were made to the studio record.");
                    window.location.href="./view-all-studios.php";
                  </script>';
        }
        exit();
    } else {
        echo "<script>alert('Error: " . addslashes($updateStmt->error) . "'); window.history.back();</script>";
    }
    $updateStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | Update Studio">
    <meta name="description" content="Mags Studios | Update Studio">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Update Studio | <?= ucfirst($user_type); ?> Dashboard</title>
    <link rel="shortcut icon" href="../assets/images/0/logo/favicon/favicon.ico">

    <!-- Daterangepicker css -->
    <link rel="stylesheet" href="assets/vendor/daterangepicker/daterangepicker.css">

    <!-- Theme Config Js -->
    <script src="assets/js/config.js"></script>

    <!-- App css -->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    
    <!-- TinyMCE Script -->
    <script src="assets/js/tinymce/tinymce.min.js"></script>
    
    <style>
        /* Custom Form Styling */
        .form-control {
            border: 2px solid #e8ecef;
            border-radius: 8px !important;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #ffffff;
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            background-color: #ffffff;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        /* Remove TinyMCE border issues */
        .tox-tinymce {
            border: 2px solid #e8ecef !important;
            border-radius: 8px !important;
        }
        
        .tox-tinymce.tox-tinymce--focus {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15) !important;
        }
        
        /* Media Upload Styling */
        .media-upload-container {
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transition: all 0.3s ease;
            cursor: pointer;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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
            background: linear-gradient(45deg, transparent 30%, rgba(13, 110, 253, 0.05) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .media-upload-container:hover {
            border-color: #0d6efd;
            background: linear-gradient(135deg, #e7f1ff 0%, #cce5ff 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.15);
        }
        
        .media-upload-container:hover::before {
            transform: translateX(100%);
        }
        
        .media-upload-container.dragover {
            border-color: #198754;
            background: linear-gradient(135deg, #d1e7dd 0%, #badbcc 100%);
            transform: scale(1.02);
        }
        
        .upload-icon {
            font-size: 56px;
            color: #6c757d;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .media-upload-container:hover .upload-icon {
            color: #0d6efd;
            transform: scale(1.1);
        }
        
        /* File Preview Styling */
        .file-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .file-item {
            position: relative;
            width: 120px;
            height: 120px;
            border: 2px solid #e8ecef;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .file-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: #0d6efd;
        }
        
        .file-item img,
        .file-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .file-item .file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #6c757d;
            font-size: 32px;
        }
        
        .file-remove {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }
        
        .file-remove:hover {
            background: linear-gradient(135deg, #c82333 0%, #a02834 100%);
            transform: scale(1.2);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }
        
        .file-name {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 100%);
            color: white;
            font-size: 10px;
            padding: 8px 6px 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Existing Media Styling */
        .existing-media-container {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #e8ecef;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .existing-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .existing-media-item {
            position: relative;
            width: 120px;
            height: 120px;
            border: 2px solid #e8ecef;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .existing-media-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: #0d6efd;
        }

        .existing-media-item img,
        .existing-media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-type-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%);
            color: white;
            font-size: 9px;
            font-weight: 600;
            padding: 4px 6px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .existing-media-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .media-preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-radius: 8px;
        }
        
        .clear-all-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }
        
        .clear-all-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #a02834 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        /* Loading Spinner */
        .loading-spinner {
            display: none;
            width: 24px;
            height: 24px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Section Headers - Changed to dark blue shade */
        .section-header {
            background: linear-gradient(135deg, #1e3d59 0%, #2c5aa0 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(30, 61, 89, 0.3);
        }

        .section-header h4 {
            margin: 0;
            font-weight: 600;
        }

        /* Button Styling */
        .btn {
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
    </style>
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
                                <h2 class="my-4 text-center text-black">Update Studio Record</h2>
                                <p class="text-center text-muted">
                                    Editing: <strong><?php echo htmlspecialchars($studio['studio_name']); ?></strong>
                                    <?php if ($is_admin): ?>
                                        <br><small class="badge bg-primary">Admin Mode</small>
                                        <?php if (isset($studio['owner_name'])): ?>
                                            | Owner: <?= htmlspecialchars($studio['owner_name']); ?> (<?= htmlspecialchars($studio['owner_email']); ?>)
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="main">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            <form class="pb-5" action='<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $studio_id; ?>'
                                method='POST' enctype="multipart/form-data">

                                <!-- Studio Basic Information -->
                                <div class="section-header">
                                    <h4><i class="ri-building-line me-2"></i>Studio Information</h4>
                                </div>

                                <div class="row">
                                    <!-- Owner ID (Read-only) -->
                                    <div class="col-md-6 mb-3">
                                        <label for="owner_id" class="form-label"><b>Owner ID</b></label>
                                        <input type="text" class="form-control" id="owner_id"
                                            value="<?php echo htmlspecialchars($studio['owner_id']); ?>" readonly
                                            style="background-color: #f8f9fa;">
                                        <?php if ($is_admin && isset($studio['owner_name'])): ?>
                                            <small class="text-muted">Owner: <?= htmlspecialchars($studio['owner_name']); ?></small>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Company Name -->
                                    <div class="col-md-6 mb-3">
                                        <label for="company_name" class="form-label"><b>Company Name</b></label>
                                        <input type="text" class="form-control" id="company_name"
                                            name="company_name" placeholder="Enter Company Name" 
                                            value="<?php echo htmlspecialchars($studio['company_name']); ?>" required>
                                    </div>

                                    <!-- Studio Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="studio_name" class="form-label"><b>Studio Name</b></label>
                                        <input type="text" class="form-control" id="studio_name"
                                            name="studio_name" placeholder="Enter Studio Name" 
                                            value="<?php echo htmlspecialchars($studio['studio_name']); ?>" required>
                                    </div>
                                </div>

                                <!-- Media Section -->
                                <div class="section-header">
                                    <h4><i class="ri-image-line me-2"></i>Studio Media</h4>
                                </div>

                                <!-- Existing Media Display -->
                                <div class="mb-4">
                                    <label class="form-label"><b>Current Media Files</b></label>
                                    <div class="existing-media-container">
                                        <?php
                                        $existing_photos = json_decode($studio['photo_urls'], true) ?? [];
                                        $existing_videos = json_decode($studio['video_urls'], true) ?? [];
                                        $total_existing = count($existing_photos) + count($existing_videos);
                                        ?>
                                        
                                        <?php if ($total_existing > 0): ?>
                                            <div class="existing-media-header">
                                                <p class="text-muted mb-0">
                                                    <i class="ri-information-line me-1"></i>
                                                    Currently <?= $total_existing; ?> media files (<?= count($existing_photos); ?> images, <?= count($existing_videos); ?> videos)
                                                </p>
                                                <small class="text-danger">Click the × button to remove files</small>
                                            </div>
                                            <div class="existing-media-grid">
                                                <?php foreach ($existing_photos as $photo): ?>
                                                    <div class="existing-media-item" data-media-path="<?= htmlspecialchars($photo); ?>" data-media-type="image">
                                                        <span class="media-type-badge">IMG</span>
                                                        <button type="button" class="file-remove" onclick="deleteExistingMedia('<?= htmlspecialchars($photo); ?>', 'image', this)">×</button>
                                                        <?php if (file_exists($photo)): ?>
                                                            <img src="<?= htmlspecialchars($photo); ?>" alt="Studio Photo" title="<?= basename($photo); ?>">
                                                        <?php else: ?>
                                                            <div class="file-icon">
                                                                <i class="ri-image-line"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                                
                                                <?php foreach ($existing_videos as $video): ?>
                                                    <div class="existing-media-item" data-media-path="<?= htmlspecialchars($video); ?>" data-media-type="video">
                                                        <span class="media-type-badge">VID</span>
                                                        <button type="button" class="file-remove" onclick="deleteExistingMedia('<?= htmlspecialchars($video); ?>', 'video', this)">×</button>
                                                        <?php if (file_exists($video)): ?>
                                                            <video muted>
                                                                <source src="<?= htmlspecialchars($video); ?>" type="video/mp4">
                                                            </video>
                                                        <?php else: ?>
                                                            <div class="file-icon">
                                                                <i class="ri-video-line"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted mb-0">
                                                <i class="ri-image-line me-1"></i>
                                                No existing media files
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Add New Media -->
                                <div class="mb-4">
                                    <label class="form-label"><b>Add New Media (Images & Videos)</b></label>
                                    
                                    <!-- Hidden file input -->
                                    <input type="file" id="media_files" name="media_files[]" multiple 
                                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,video/mp4,video/avi,video/mov,video/wmv,video/webm" 
                                           style="display: none;">
                                    
                                    <!-- Clickable upload area -->
                                    <div class="media-upload-container" id="upload-container">
                                        <i class="ri-upload-cloud-2-line upload-icon"></i>
                                        <h6 class="mt-2 mb-1">Drag & Drop or Click to Upload New Media</h6>
                                        <p class="text-muted mb-2">Upload additional images and videos for your studio</p>
                                        <small class="text-muted">
                                            Supported formats: JPG, PNG, GIF, WebP, MP4, AVI, MOV, WMV, WebM<br>
                                            Maximum file size: 50MB per file<br>
                                            <em>New files will be added to existing media</em>
                                        </small>
                                    </div>
                                    
                                    <!-- New file preview area -->
                                    <div id="file-preview-section" style="display: none;">
                                        <div class="media-preview-header">
                                            <h6 class="mb-0">New Media Files to Upload</h6>
                                            <button type="button" class="clear-all-btn" id="clear-all-btn">
                                                <i class="ri-delete-bin-line me-1"></i>Clear All
                                            </button>
                                        </div>
                                        <div class="file-preview" id="file-preview"></div>
                                    </div>
                                </div>

                                <!-- Address Information -->
                                <div class="section-header">
                                    <h4><i class="ri-map-pin-line me-2"></i>Address Information</h4>
                                </div>

                                <div class="row">
                                    <!-- Address Line 1 -->
                                    <div class="col-md-6 mb-3">
                                        <label for="address_line1" class="form-label"><b>Address Line 1</b></label>
                                        <input type="text" class="form-control" id="address_line1"
                                            name="address_line1" placeholder="Enter Address Line 1" 
                                            value="<?php echo htmlspecialchars($studio['address_line1']); ?>" required>
                                    </div>

                                    <!-- Address Line 2 -->
                                    <div class="col-md-6 mb-3">
                                        <label for="address_line2" class="form-label"><b>Address Line 2</b></label>
                                        <input type="text" class="form-control" id="address_line2"
                                            name="address_line2" placeholder="Enter Address Line 2"
                                            value="<?php echo htmlspecialchars($studio['address_line2']); ?>">
                                    </div>

                                    <!-- City -->
                                    <div class="col-md-3 mb-3">
                                        <label for="city" class="form-label"><b>City</b></label>
                                        <input type="text" class="form-control" id="city"
                                            name="city" placeholder="Enter City" 
                                            value="<?php echo htmlspecialchars($studio['city']); ?>" required>
                                    </div>

                                    <!-- State -->
                                    <div class="col-md-3 mb-3">
                                        <label for="state" class="form-label"><b>State</b></label>
                                        <input type="text" class="form-control" id="state"
                                            name="state" placeholder="Enter State" 
                                            value="<?php echo htmlspecialchars($studio['state']); ?>" required>
                                    </div>

                                    <!-- Country -->
                                    <div class="col-md-3 mb-3">
                                        <label for="country" class="form-label"><b>Country</b></label>
                                        <input type="text" class="form-control" id="country"
                                            name="country" placeholder="Enter Country" 
                                            value="<?php echo htmlspecialchars($studio['country']); ?>" required>
                                    </div>

                                    <!-- Postal Code -->
                                    <div class="col-md-3 mb-3">
                                        <label for="postal_code" class="form-label"><b>Postal Code</b></label>
                                        <input type="text" class="form-control" id="postal_code"
                                            name="postal_code" placeholder="Enter Postal Code" 
                                            value="<?php echo htmlspecialchars($studio['postal_code']); ?>" required>
                                    </div>

                                    <!-- Location Coordinates -->
                                    <div class="col-md-6 mb-3">
                                        <label for="latitude" class="form-label"><b>Latitude</b></label>
                                        <input type="number" step="any" class="form-control" id="latitude"
                                            name="latitude" placeholder="Enter Latitude"
                                            value="<?php echo htmlspecialchars($studio['latitude']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="longitude" class="form-label"><b>Longitude</b></label>
                                        <input type="number" step="any" class="form-control" id="longitude"
                                            name="longitude" placeholder="Enter Longitude"
                                            value="<?php echo htmlspecialchars($studio['longitude']); ?>">
                                    </div>
                                </div>

                                <!-- Studio Specifications -->
                                <div class="section-header">
                                    <h4><i class="ri-settings-line me-2"></i>Studio Specifications</h4>
                                </div>

                                <div class="row">
                                    <!-- Area -->
                                    <div class="col-md-6 mb-3">
                                        <label for="area_sqft" class="form-label"><b>Area (Square Feet)</b></label>
                                        <input type="number" class="form-control" id="area_sqft"
                                            name="area_sqft" placeholder="Enter Area in Square Feet"
                                            value="<?php echo htmlspecialchars($studio['area_sqft']); ?>">
                                    </div>

                                    <!-- Ceiling Height -->
                                    <div class="col-md-6 mb-3">
                                        <label for="ceiling_height_ft" class="form-label"><b>Ceiling Height (Feet)</b></label>
                                        <input type="number" step="0.1" class="form-control" id="ceiling_height_ft"
                                            name="ceiling_height_ft" placeholder="Enter Ceiling Height in Feet"
                                            value="<?php echo htmlspecialchars($studio['ceiling_height_ft']); ?>">
                                    </div>
                                </div>

                                <!-- Studio Details -->
                                <div class="section-header">
                                    <h4><i class="ri-list-check me-2"></i>Studio Details</h4>
                                </div>

                                <!-- Features -->
                                <div class="mb-3">
                                    <label for="features" class="form-label"><b>Features</b></label>
                                    <textarea class="form-control tinymce-editor" id="features"
                                        name="features" placeholder="List studio features (e.g., WiFi, Professional Lighting, Green Screen, Sound System, etc.)"><?php echo htmlspecialchars($studio['features']); ?></textarea>
                                </div>

                                <!-- Rooms Details -->
                                <div class="mb-3">
                                    <label for="rooms_details" class="form-label"><b>Rooms Details</b></label>
                                    <textarea class="form-control tinymce-editor" id="rooms_details"
                                        name="rooms_details" placeholder="Describe rooms and spaces available (e.g., Main Hall: 500 sq ft with 50 person capacity, Makeup Room: 100 sq ft, etc.)"><?php echo htmlspecialchars($studio['rooms_details']); ?></textarea>
                                </div>

                                <!-- Pricing & Business Details -->
                                <div class="section-header">
                                    <h4><i class="ri-money-dollar-circle-line me-2"></i>Pricing & Business</h4>
                                </div>

                                <div class="row">
                                    <!-- Pricing Details -->
                                    <div class="col-md-6 mb-3">
                                        <label for="pricing_details" class="form-label"><b>Pricing Details</b></label>
                                        <textarea class="form-control tinymce-editor" id="pricing_details"
                                            name="pricing_details" placeholder="Enter pricing information (e.g., Hourly Rate: $100, Daily Rate: $800, Special Packages available)"><?php echo htmlspecialchars($studio['pricing_details']); ?></textarea>
                                    </div>

                                    <!-- Addons Details -->
                                    <div class="col-md-6 mb-3">
                                        <label for="addons_details" class="form-label"><b>Addons Details</b></label>
                                        <textarea class="form-control tinymce-editor" id="addons_details"
                                            name="addons_details" placeholder="List available add-ons (e.g., Lighting Kit: $20, Camera Equipment: $50, Makeup Artist: $100)"><?php echo htmlspecialchars($studio['addons_details']); ?></textarea>
                                    </div>
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="mb-3">
                                    <label for="terms_conditions" class="form-label"><b>Terms & Conditions</b></label>
                                    <textarea class="form-control tinymce-editor" id="terms_conditions"
                                        name="terms_conditions" placeholder="Enter terms and conditions for studio usage"><?php echo htmlspecialchars($studio['terms_conditions']); ?></textarea>
                                </div>

                                <!-- Availability & Scheduling -->
                                <div class="section-header">
                                    <h4><i class="ri-calendar-line me-2"></i>Availability & Scheduling</h4>
                                </div>

                                <div class="row">
                                    <!-- Availability Criteria -->
                                    <div class="col-md-6 mb-3">
                                        <label for="availability_criteria" class="form-label"><b>Availability Criteria</b></label>
                                        <textarea class="form-control tinymce-editor" id="availability_criteria"
                                            name="availability_criteria" placeholder="Set availability rules (e.g., Maximum 5 bookings per day, Advance booking required)"><?php echo htmlspecialchars($studio['availability_criteria']); ?></textarea>
                                    </div>

                                    <!-- Time Slot Options -->
                                    <div class="col-md-6 mb-3">
                                        <label for="time_slot_options" class="form-label"><b>Time Slot Options</b></label>
                                        <textarea class="form-control tinymce-editor" id="time_slot_options"
                                            name="time_slot_options" placeholder="Define available time slot durations (e.g., 2 hours, 4 hours, 8 hours, Full day)"><?php echo htmlspecialchars($studio['time_slot_options']); ?></textarea>
                                    </div>

                                    <!-- Default Timings -->
                                    <div class="col-md-6 mb-3">
                                        <label for="default_timings" class="form-label"><b>Default Timings</b></label>
                                        <textarea class="form-control tinymce-editor" id="default_timings"
                                            name="default_timings" placeholder="Set default operating hours (e.g., Monday-Friday: 9:00 AM - 6:00 PM, Saturday-Sunday: 10:00 AM - 8:00 PM)"><?php echo htmlspecialchars($studio['default_timings']); ?></textarea>
                                    </div>

                                    <!-- Exceptions -->
                                    <div class="col-md-6 mb-3">
                                        <label for="exceptions" class="form-label"><b>Exceptions</b></label>
                                        <textarea class="form-control tinymce-editor" id="exceptions"
                                            name="exceptions" placeholder="Set date-specific exceptions (e.g., Closed on public holidays, Special hours during festivals)"><?php echo htmlspecialchars($studio['exceptions']); ?></textarea>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="text-center mt-5">
                                    <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                                        <a href="./view-all-studios.php" 
                                           class="btn btn-secondary d-flex align-items-center justify-content-center" 
                                           style="width:200px; height: 50px;">
                                           <i class="ri-arrow-left-line me-2"></i>Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center"
                                                style="width:200px; height: 50px;">
                                                <i class="ri-save-line me-2"></i>Update Studio
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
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
    </div>

    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.min.js"></script>

    <!-- TinyMCE and Media Management JavaScript -->
    <script>
        // Initialize TinyMCE for rich text areas
        tinymce.init({
            selector: 'textarea.tinymce-editor',
            height: 300,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; }',
            branding: false,
            promotion: false,
            setup: function(editor) {
                editor.on('init', function() {
                    // Custom styling after initialization
                    editor.getContainer().style.border = '2px solid #e8ecef';
                    editor.getContainer().style.borderRadius = '8px';
                });
                
                editor.on('focus', function() {
                    editor.getContainer().style.borderColor = '#0d6efd';
                    editor.getContainer().style.boxShadow = '0 0 0 0.25rem rgba(13, 110, 253, 0.15)';
                });
                
                editor.on('blur', function() {
                    editor.getContainer().style.borderColor = '#e8ecef';
                    editor.getContainer().style.boxShadow = 'none';
                });
            }
        });

        // Global variable to store selected files for new uploads
        let selectedFiles = [];

        // Function to delete existing media files
        function deleteExistingMedia(mediaPath, mediaType, buttonElement) {
            if (confirm('Are you sure you want to delete this media file? This action cannot be undone.')) {
                // Show loading state
                const mediaItem = buttonElement.parentElement;
                const originalContent = mediaItem.innerHTML;
                mediaItem.innerHTML = '<div class="loading-spinner" style="display: block;"></div>';
                
                // Create form data
                const formData = new FormData();
                formData.append('action', 'delete_media');
                formData.append('media_path', mediaPath);
                formData.append('media_type', mediaType);

                // Send AJAX request
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Remove the media item from DOM with animation
                        mediaItem.style.animation = 'fadeOut 0.5s ease-out';
                        setTimeout(() => {
                            mediaItem.remove();
                            // Update media count
                            updateMediaCount();
                        }, 500);
                    } else {
                        // Restore original content on error
                        mediaItem.innerHTML = originalContent;
                        alert('Error deleting media: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    // Restore original content on error
                    mediaItem.innerHTML = originalContent;
                    alert('Error deleting media: ' + error.message);
                });
            }
        }

        // Function to update media count display
        function updateMediaCount() {
            const mediaGrid = document.querySelector('.existing-media-grid');
            const mediaHeader = document.querySelector('.existing-media-header p');
            
            if (mediaGrid && mediaHeader) {
                const imageCount = mediaGrid.querySelectorAll('[data-media-type="image"]').length;
                const videoCount = mediaGrid.querySelectorAll('[data-media-type="video"]').length;
                const totalCount = imageCount + videoCount;
                
                if (totalCount > 0) {
                    mediaHeader.innerHTML = `<i class="ri-information-line me-1"></i>Currently ${totalCount} media files (${imageCount} images, ${videoCount} videos)`;
                } else {
                    mediaGrid.parentElement.innerHTML = '<p class="text-muted mb-0"><i class="ri-image-line me-1"></i>No existing media files</p>';
                }
            }
        }

        // Initialize file upload functionality
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('media_files');
            const uploadContainer = document.getElementById('upload-container');
            const clearAllBtn = document.getElementById('clear-all-btn');

            // Click handler for upload container
            uploadContainer.addEventListener('click', function() {
                fileInput.click();
            });

            // File input change handler
            fileInput.addEventListener('change', function(e) {
                handleFileSelect(e.target.files);
            });

            // Clear all button handler
            clearAllBtn.addEventListener('click', function() {
                clearAllFiles();
            });

            // Drag and drop handlers
            uploadContainer.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.add('dragover');
            });

            uploadContainer.addEventListener('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.remove('dragover');
            });

            uploadContainer.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFileSelect(files);
                }
            });
        });

        // New media upload functionality
        function handleFileSelect(files) {
            if (files && files.length > 0) {
                // Add new files to the selectedFiles array
                for (let i = 0; i < files.length; i++) {
                    selectedFiles.push({
                        file: files[i],
                        id: Date.now() + '_' + i + '_' + Math.random(),
                        url: URL.createObjectURL(files[i])
                    });
                }
                displaySelectedFiles();
                updateFileInput();
            }
        }

        function displaySelectedFiles() {
            const previewContainer = document.getElementById('file-preview');
            const previewSection = document.getElementById('file-preview-section');
            
            if (!previewContainer) return;
            
            if (selectedFiles.length > 0) {
                previewSection.style.display = 'block';
                previewContainer.innerHTML = '';
                
                selectedFiles.forEach((fileObj, index) => {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    fileItem.setAttribute('data-file-id', fileObj.id);

                    // Remove button
                    const removeBtn = document.createElement('button');
                    removeBtn.className = 'file-remove';
                    removeBtn.innerHTML = '×';
                    removeBtn.type = 'button';
                    removeBtn.onclick = (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        removeFile(fileObj.id);
                    };

                    if (fileObj.file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = fileObj.url;
                        img.alt = fileObj.file.name;
                        fileItem.appendChild(img);
                    } else if (fileObj.file.type.startsWith('video/')) {
                        const video = document.createElement('video');
                        video.src = fileObj.url;
                        video.muted = true;
                        video.controls = false;
                        fileItem.appendChild(video);
                    } else {
                        const icon = document.createElement('div');
                        icon.className = 'file-icon';
                        icon.innerHTML = '<i class="ri-file-line"></i>';
                        fileItem.appendChild(icon);
                    }

                    const fileName = document.createElement('div');
                    fileName.className = 'file-name';
                    fileName.textContent = fileObj.file.name;
                    fileItem.appendChild(fileName);
                    
                    fileItem.appendChild(removeBtn);
                    previewContainer.appendChild(fileItem);
                });
            } else {
                previewSection.style.display = 'none';
            }
        }

        function removeFile(fileId) {
            // Find and clean up object URL
            const fileObj = selectedFiles.find(f => f.id === fileId);
            if (fileObj && fileObj.url) {
                URL.revokeObjectURL(fileObj.url);
            }
            
            // Remove file from selectedFiles array
            selectedFiles = selectedFiles.filter(f => f.id !== fileId);
            displaySelectedFiles();
            updateFileInput();
        }

        function clearAllFiles() {
            // Clean up all object URLs
            selectedFiles.forEach(fileObj => {
                if (fileObj.url) {
                    URL.revokeObjectURL(fileObj.url);
                }
            });
            
            selectedFiles = [];
            displaySelectedFiles();
            updateFileInput();
        }

        function updateFileInput() {
            const fileInput = document.getElementById('media_files');
            const dt = new DataTransfer();
            
            selectedFiles.forEach(fileObj => {
                dt.items.add(fileObj.file);
            });
            
            fileInput.files = dt.files;
        }

        // Add CSS for fadeOut animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from { 
                    opacity: 1; 
                    transform: scale(1); 
                }
                to { 
                    opacity: 0; 
                    transform: scale(0.8); 
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>