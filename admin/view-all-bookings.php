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

// Determine user type for filtering and display
$user_type = $is_admin ? 'admin' : 'owner';

$search = isset($_GET['search']) ? mysqli_real_escape_string($link, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($link, $_GET['status']) : '';

// Build the SQL query based on user type
if ($is_admin) {
    // Admin can see all bookings
    $sql = "SELECT b.*, s.studio_name, s.company_name, u.name as user_name, u.email as user_email 
            FROM bookings b 
            LEFT JOIN studios s ON b.studio_id = s.id 
            LEFT JOIN users u ON b.user_id = u.id 
            WHERE 1=1";
} else {
    // Owner can only see bookings for their studios
    $owner_id = $_SESSION['owner-id'];
    $sql = "SELECT b.*, s.studio_name, s.company_name, u.name as user_name, u.email as user_email 
            FROM bookings b 
            LEFT JOIN studios s ON b.studio_id = s.id 
            LEFT JOIN users u ON b.user_id = u.id 
            WHERE s.owner_id = '$owner_id'";
}

// Add search conditions
if (!empty($search)) {
    $sql .= " AND (s.studio_name LIKE '%$search%' OR s.company_name LIKE '%$search%' OR u.name LIKE '%$search%' OR u.email LIKE '%$search%')";
}

// Add status filter
if (!empty($status_filter)) {
    $sql .= " AND b.status = '$status_filter'";
}

$sql .= " ORDER BY b.id DESC";

$result = mysqli_query($link, $sql);
$count = mysqli_num_rows($result);

// Function to format addon data for display
function formatAddons($addons_json) {
    if (empty($addons_json)) return 'None';
    
    $addons = json_decode($addons_json, true);
    if (!is_array($addons)) return $addons_json;
    
    $formatted = [];
    foreach ($addons as $addon) {
        if (is_string($addon)) {
            $formatted[] = $addon;
        } elseif (is_array($addon) && isset($addon['name'])) {
            $formatted[] = $addon['name'];
        }
    }
    
    return !empty($formatted) ? implode(', ', $formatted) : 'None';
}

// Function to get status badge class
function getStatusBadge($status) {
    switch(strtolower($status)) {
        case 'confirmed': return 'badge bg-success';
        case 'pending': return 'badge bg-warning text-dark';
        case 'cancelled': return 'badge bg-danger';
        case 'completed': return 'badge bg-info';
        default: return 'badge bg-secondary';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Digimag">
    <meta name="title" content="Mags Studios | <?= ucfirst($user_type); ?> Dashboard - View Bookings">
    <meta name="description" content="Mags Studios - View All Bookings">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>View All Bookings | Mags Studios</title>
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
    
    <script>
        function view_redirect(a) {
            window.location = "./single-booking-record.php?id=" + a;
        }

        function update_redirect(a) {
            window.location = "./update-booking-status.php?id=" + a;
        }

        function delete_redirect(a) {
            if (confirm('Are you sure you want to delete this booking?')) {
                window.location = "./delete-booking-script.php?id=" + a;
            }
        }

        // Function to export bookings data
        function exportBookings() {
            let url = "./export-bookings.php";
            let params = new URLSearchParams();
            
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('statusFilter').value;
            
            if (search) params.append('search', search);
            if (status) params.append('status', status);
            
            if (params.toString()) {
                url += '?' + params.toString();
            }
            
            window.open(url, '_blank');
        }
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
                                <h2 class="mt-4 text-center text-black">
                                    View All Bookings
                                    <?php if ($is_owner): ?>
                                        <small class="text-muted">(Your Studios Only)</small>
                                    <?php endif; ?>
                                </h2>
                                <p class="text-center text-muted">Total Bookings: <?php echo $count; ?></p>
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
                        
                        <!-- Search and Filter Controls -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="GET" action="" id="filterForm" class="row g-3">
                                    <div class="col-md-6">
                                        <label for="searchInput" class="form-label">Search Bookings</label>
                                        <input type="text" class="form-control rounded-pill" name="search" id="searchInput"
                                            placeholder="Search by studio name, company, user name or email"
                                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="statusFilter" class="form-label">Filter by Status</label>
                                        <select class="form-select rounded-pill" name="status" id="statusFilter">
                                            <option value="">All Statuses</option>
                                            <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                            <option value="confirmed" <?= (isset($_GET['status']) && $_GET['status'] == 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="d-grid w-100">
                                            <button type="submit" class="btn btn-primary rounded-pill mb-2">
                                                <i class="ri-search-line me-1"></i>Filter
                                            </button>
                                            <button type="button" class="btn btn-success rounded-pill" onclick="exportBookings()">
                                                <i class="ri-download-line me-1"></i>Export
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <?php if ($count > 0): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center">Booking ID</th>
                                            <th>Studio Details</th>
                                            <th>Customer Info</th>
                                            <th class="text-center">Booking Period</th>
                                            <th class="text-center">Status</th>
                                            <th>Selected Addons</th>
                                            <th class="text-center">Total Price</th>
                                            <th class="text-center">Created At</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)): ?>
                                            <tr>
                                                <td class="text-center fw-bold"><?= htmlspecialchars($row['id']) ?></td>
                                                <td>
                                                    <div>
                                                        <strong><?= htmlspecialchars($row['studio_name'] ?? 'N/A') ?></strong><br>
                                                        <small class="text-muted"><?= htmlspecialchars($row['company_name'] ?? 'N/A') ?></small><br>
                                                        <small class="badge bg-light text-dark">Studio ID: <?= htmlspecialchars($row['studio_id']) ?></small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong><?= htmlspecialchars($row['user_name'] ?? 'N/A') ?></strong><br>
                                                        <small class="text-muted"><?= htmlspecialchars($row['user_email'] ?? 'N/A') ?></small><br>
                                                        <small class="badge bg-light text-dark">User ID: <?= htmlspecialchars($row['user_id']) ?></small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <strong>Start:</strong> <?= date('M d, Y H:i', strtotime($row['start_datetime'])) ?><br>
                                                        <strong>End:</strong> <?= date('M d, Y H:i', strtotime($row['end_datetime'])) ?><br>
                                                        <?php
                                                        $duration = strtotime($row['end_datetime']) - strtotime($row['start_datetime']);
                                                        $hours = floor($duration / 3600);
                                                        $minutes = floor(($duration % 3600) / 60);
                                                        ?>
                                                        <small class="badge bg-info">Duration: <?= $hours ?>h <?= $minutes ?>m</small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="<?= getStatusBadge($row['status']) ?>">
                                                        <?= ucfirst(htmlspecialchars($row['status'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div style="max-width: 200px;">
                                                        <?= formatAddons($row['selected_addons']) ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <strong class="text-success">₹<?= number_format($row['total_price'], 2) ?></strong>
                                                </td>
                                                <td class="text-center">
                                                    <?= date('M d, Y H:i', strtotime($row['created_at'])) ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group-vertical" role="group">
                                                        <button class="btn btn-sm btn-primary mb-1"
                                                            onclick="view_redirect(<?= $row['id'] ?>)" 
                                                            title="View Details">
                                                            <i class="ri-eye-line"></i> View
                                                        </button>
                                                        <button class="btn btn-sm btn-warning mb-1"
                                                            onclick="update_redirect(<?= $row['id'] ?>)"
                                                            title="Update Status">
                                                            <i class="ri-edit-line"></i> Update
                                                        </button>
                                                        <?php if ($is_admin): ?>
                                                        <button class="btn btn-sm btn-danger"
                                                            onclick="delete_redirect(<?= $row['id'] ?>)"
                                                            title="Delete Booking">
                                                            <i class="ri-delete-bin-line"></i> Delete
                                                        </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Summary Cards -->
                            <?php
                            // Calculate summary statistics
                            mysqli_data_seek($result, 0);
                            $total_revenue = 0;
                            $status_counts = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
                            
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                $total_revenue += floatval($row['total_price']);
                                if (isset($status_counts[strtolower($row['status'])])) {
                                    $status_counts[strtolower($row['status'])]++;
                                }
                            }
                            ?>
                            
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="card text-center bg-primary text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Total Bookings</h5>
                                            <h3><?= $count ?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-success text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Total Revenue</h5>
                                            <h3>₹<?= number_format($total_revenue, 2) ?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-warning text-dark">
                                        <div class="card-body">
                                            <h5 class="card-title">Pending</h5>
                                            <h3><?= $status_counts['pending'] ?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-info text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Confirmed</h5>
                                            <h3><?= $status_counts['confirmed'] ?></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php else: ?>
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="ri-calendar-todo-line display-1 text-muted"></i>
                                    <h4 class="mt-3">No Bookings Found</h4>
                                    <p class="text-muted">
                                        <?php if (!empty($search) || !empty($status_filter)): ?>
                                            No bookings match your search criteria. Try adjusting your filters.
                                        <?php else: ?>
                                            There are no bookings to display at the moment.
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($search) || !empty($status_filter)): ?>
                                        <a href="./view-all-bookings.php" class="btn btn-primary rounded-pill">
                                            <i class="ri-refresh-line me-1"></i>Clear Filters
                                        </a>
                                    <?php endif; ?>
                                </div>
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
        const statusFilter = document.getElementById('statusFilter');

        // Auto-clear functionality
        searchInput.addEventListener('input', function () {
            if (this.value.trim() === '' && statusFilter.value === '') {
                // Automatically reload all data when both filters are cleared
                window.location.href = window.location.pathname;
            }
        });

        statusFilter.addEventListener('change', function () {
            if (this.value === '' && searchInput.value.trim() === '') {
                // Automatically reload all data when both filters are cleared
                window.location.href = window.location.pathname;
            }
        });

        // Auto-submit form on status change
        statusFilter.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>

</body>

</html>