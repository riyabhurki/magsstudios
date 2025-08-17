<?php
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
$current_user_id = null;

if ($is_admin) {
    // Admin can see all studios
    $current_user_id = isset($_SESSION['admin-id']) ? $_SESSION['admin-id'] : null;
} else {
    // Owner can only see their own studios
    $current_user_id = isset($_SESSION['owner-id']) ? $_SESSION['owner-id'] : null;
}

// Build search query
$search = isset($_GET['search']) ? mysqli_real_escape_string($link, $_GET['search']) : '';

// Build SQL query based on user type
if ($is_admin) {
    // Admin sees all studios with owner information
    $sql = "SELECT s.*, u.name as owner_name, u.email as owner_email 
            FROM studios s 
            LEFT JOIN users u ON s.owner_id = u.id 
            WHERE (s.company_name LIKE '%$search%' 
                   OR s.studio_name LIKE '%$search%' 
                   OR u.name LIKE '%$search%') 
            ORDER BY s.id DESC";
} else {
    // Owner sees only their studios
    $sql = "SELECT s.*, u.name as owner_name, u.email as owner_email 
            FROM studios s 
            LEFT JOIN users u ON s.owner_id = u.id 
            WHERE s.owner_id = '$current_user_id' 
                  AND (s.company_name LIKE '%$search%' 
                       OR s.studio_name LIKE '%$search%') 
            ORDER BY s.id DESC";
}

$result = mysqli_query($link, $sql);
$count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | <?= ucfirst($user_type); ?> Dashboard">
    <meta name="description" content="Mags Studios">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>View All Studios - Mags Studios</title>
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

    <style>
        .studio-thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .action-buttons {
            white-space: nowrap;
        }
        
        .action-buttons .btn {
            margin: 0 2px;
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
        
        .studio-name-link {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }
        
        .studio-name-link:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }
        
        .owner-info {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .media-count {
            font-size: 0.75rem;
            color: #6c757d;
            display: block;
        }
    </style>

    <script>
        function view_redirect(id) {
            window.location = "./single-studio-record.php?id=" + id;
        }

        function update_redirect(id) {
            document.cookie = 'studio_update_id=' + id + '; path=/';
            window.location = "./update-studio-record.php";
        }

        function delete_redirect(id) {
            if (confirm('Are you sure you want to delete this studio? This action cannot be undone.')) {
                sessionStorage.setItem("deleteStudioID", id);
                document.cookie = 'studio_delete_id=' + id + '; path=/';
                window.location = "./delete-studio-script.php";
            }
        }
    </script>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php include './header.php' ?>

        <!-- Start Page Content -->
        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="<?= $is_admin ? './admin-dashboard.php' : './owner-dashboard.php'; ?>">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item active">View Studios</li>
                                    </ol>
                                </div>
                                <h2 class="mt-4 text-center text-dark">
                                    <i class="ri-building-line me-2"></i>
                                    <?= $is_admin ? 'All Studio Records' : 'My Studio Records'; ?>
                                </h2>
                                <p class="text-center text-muted">
                                    Total Studios: <span class="fw-bold text-primary"><?php echo $count; ?></span>
                                    <?php if ($is_admin): ?>
                                        | Viewing as: <span class="fw-bold text-success">Admin</span>
                                    <?php else: ?>
                                        | Viewing as: <span class="fw-bold text-info">Owner</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                </div>
                <!-- container -->

            </div>
            <!-- content -->
            
            <div class="main">
                <div class="container-fluid row m-0 p-0 justify-content-center">
                    <div class="col-md-11 p-0">
                        
                        <!-- Search and Add Button Section -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="form-inputs">
                                    <form method="GET" action="" id="searchForm" class="d-flex gap-2">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="ri-search-line"></i>
                                            </span>
                                            <input type="text" class="form-control" name="search" id="searchInput"
                                                placeholder="Search by studio name, company, or owner..."
                                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-search-line me-1"></i>Search
                                        </button>
                                        <?php if (!empty($search)): ?>
                                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">
                                                <i class="ri-close-line me-1"></i>Clear
                                            </a>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="./add-studios.php" class="btn btn-success">
                                    <i class="ri-add-line me-1"></i>Add New Studio
                                </a>
                            </div>
                        </div>

                        <?php if ($count > 0): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 80px;">Image</th>
                                            <th>Studio Details</th>
                                            <?php if ($is_admin): ?>
                                                <th>Owner Info</th>
                                            <?php endif; ?>
                                            <th>Location</th>
                                            <th>Specifications</th>
                                            <th>Created</th>
                                            <th style="width: 140px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)): 
                                            // Parse photo URLs from JSON
                                            $photo_urls = json_decode($row['photo_urls'], true);
                                            $video_urls = json_decode($row['video_urls'], true);
                                            $first_image = (!empty($photo_urls) && is_array($photo_urls)) ? $photo_urls[0] : null;
                                            
                                            // Count media files
                                            $image_count = is_array($photo_urls) ? count($photo_urls) : 0;
                                            $video_count = is_array($video_urls) ? count($video_urls) : 0;
                                            $total_media = $image_count + $video_count;
                                        ?>
                                            <tr>
                                                <!-- Studio Image -->
                                                <td class="text-center">
                                                    <?php if ($first_image && file_exists($first_image)): ?>
                                                        <img src="<?= htmlspecialchars($first_image) ?>" 
                                                             alt="Studio Image" class="studio-thumbnail"
                                                             onclick="view_redirect(<?= $row['id'] ?>)" 
                                                             style="cursor: pointer;" 
                                                             title="Click to view details">
                                                    <?php else: ?>
                                                        <div class="studio-thumbnail d-flex align-items-center justify-content-center bg-light border">
                                                            <i class="ri-image-line text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($total_media > 0): ?>
                                                        <small class="media-count">
                                                            <?= $image_count ?>📷 <?= $video_count ?>🎥
                                                        </small>
                                                    <?php endif; ?>
                                                </td>

                                                <!-- Studio Details -->
                                                <td>
                                                    <div>
                                                        <a href="javascript:void(0);" class="studio-name-link fw-bold"
                                                           onclick="view_redirect(<?= $row['id'] ?>)">
                                                            <?= htmlspecialchars($row['studio_name']) ?>
                                                        </a>
                                                    </div>
                                                    <div class="text-muted small">
                                                        <strong>Company:</strong> <?= htmlspecialchars($row['company_name']) ?>
                                                    </div>
                                                    <div class="text-muted small">
                                                        <strong>ID:</strong> #<?= htmlspecialchars($row['id']) ?>
                                                    </div>
                                                </td>

                                                <!-- Owner Info (Admin only) -->
                                                <?php if ($is_admin): ?>
                                                    <td>
                                                        <div class="owner-info">
                                                            <div class="fw-semibold">
                                                                <?= htmlspecialchars($row['owner_name'] ?: 'Unknown Owner') ?>
                                                            </div>
                                                            <div class="small text-muted">
                                                                <?= htmlspecialchars($row['owner_email'] ?: 'No email') ?>
                                                            </div>
                                                            <div class="small text-muted">
                                                                ID: <?= htmlspecialchars($row['owner_id']) ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>

                                                <!-- Location -->
                                                <td>
                                                    <div class="small">
                                                        <?php if (!empty($row['city']) || !empty($row['state'])): ?>
                                                            <div>
                                                                <i class="ri-map-pin-line me-1"></i>
                                                                <?= htmlspecialchars(trim($row['city'] . ', ' . $row['state'], ', ')) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($row['country'])): ?>
                                                            <div class="text-muted">
                                                                <?= htmlspecialchars($row['country']) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($row['postal_code'])): ?>
                                                            <div class="text-muted">
                                                                <?= htmlspecialchars($row['postal_code']) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>

                                                <!-- Specifications -->
                                                <td>
                                                    <div class="small">
                                                        <?php if (!empty($row['area_sqft'])): ?>
                                                            <div>
                                                                <i class="ri-rulers-line me-1"></i>
                                                                <?= number_format($row['area_sqft']) ?> sq ft
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($row['ceiling_height_ft'])): ?>
                                                            <div>
                                                                <i class="ri-arrow-up-down-line me-1"></i>
                                                                <?= number_format($row['ceiling_height_ft'], 1) ?> ft ceiling
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (empty($row['area_sqft']) && empty($row['ceiling_height_ft'])): ?>
                                                            <span class="text-muted">Not specified</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>

                                                <!-- Created Date -->
                                                <td>
                                                    <div class="small">
                                                        <?php if (!empty($row['created_at'])): ?>
                                                            <div>
                                                                <?= date('M d, Y', strtotime($row['created_at'])) ?>
                                                            </div>
                                                            <div class="text-muted">
                                                                <?= date('h:i A', strtotime($row['created_at'])) ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted">Unknown</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>

                                                <!-- Actions -->
                                                <td>
                                                    <div class="action-buttons">
                                                        <button class="btn btn-sm btn-primary" 
                                                                onclick="view_redirect(<?= $row['id'] ?>)" 
                                                                title="View Details">
                                                            <i class="ri-eye-line"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-warning" 
                                                                onclick="update_redirect(<?= $row['id'] ?>)"
                                                                title="Update Studio">
                                                            <i class="ri-edit-line"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" 
                                                                onclick="delete_redirect(<?= $row['id'] ?>)"
                                                                title="Delete Studio">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <!-- No Results Found -->
                            <div class="text-center my-5">
                                <div class="mb-4">
                                    <i class="ri-building-line" style="font-size: 4rem; color: #dee2e6;"></i>
                                </div>
                                <h4 class="text-muted">No Studios Found</h4>
                                <p class="text-muted mb-4">
                                    <?php if (!empty($search)): ?>
                                        No studios match your search criteria "<?= htmlspecialchars($search) ?>".
                                        <br>
                                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-link">Clear search</a> to view all studios.
                                    <?php else: ?>
                                        <?= $is_admin ? 'No studio records have been created yet.' : 'You haven\'t created any studios yet.'; ?>
                                    <?php endif; ?>
                                </p>
                                <a href="./add-studio-record.php" class="btn btn-success">
                                    <i class="ri-add-line me-1"></i>Add Your First Studio
                                </a>
                            </div>
                        <?php endif; ?>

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

        <!-- End Page content -->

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

    <script>
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');

        // Auto-clear search functionality
        searchInput.addEventListener('input', function () {
            if (this.value.trim() === '') {
                // Automatically reload all data when input is cleared
                window.location.href = window.location.pathname;
            }
        });

        // Confirmation for delete actions
        function confirmDelete(studioName) {
            return confirm(`Are you sure you want to delete "${studioName}"?\n\nThis action cannot be undone and will remove all associated data including images and videos.`);
        }

        // Enhanced delete function with studio name
        function delete_redirect_enhanced(id, studioName) {
            if (confirmDelete(studioName)) {
                sessionStorage.setItem("deleteStudioID", id);
                document.cookie = 'studio_delete_id=' + id + '; path=/';
                window.location = "./delete-studio-script.php";
            }
        }

        // Initialize tooltips if using Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize any tooltips or popovers here if needed
            console.log('Studios view loaded successfully');
            
            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl+N for new studio
                if (e.ctrlKey && e.key === 'n') {
                    e.preventDefault();
                    window.location.href = './add-studio-record.php';
                }
                
                // Focus search on Ctrl+F
                if (e.ctrlKey && e.key === 'f') {
                    e.preventDefault();
                    document.getElementById('searchInput').focus();
                }
            });
        });
    </script>

</body>

</html>