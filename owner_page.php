<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

// Database connection
$con = mysqli_connect("localhost", "root", "", "findyourspace");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user information
$email = $_SESSION['email'];
$user_query = "SELECT * FROM addowner WHERE email = '$email'";
$user_result = mysqli_query($con, $user_query);

if ($user_result && mysqli_num_rows($user_result) > 0) {
    $user_row = mysqli_fetch_assoc($user_result);
    $fname = $user_row['fname'];
} else {
    die("User not found.");
}

// Fetch property count and booking stats
$pid = $_SESSION['pid'];
$property_query = "SELECT COUNT(*) as property_count FROM addroom WHERE pid = '$pid'";
$property_result = mysqli_query($con, $property_query);
$property_count = 0;
if ($property_result) {
    $property_row = mysqli_fetch_assoc($property_result);
    $property_count = $property_row['property_count'];
}

$booking_query = "SELECT 
                    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved_count,
                    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected_count
                  FROM booking WHERE pid = '$pid'";
$booking_result = mysqli_query($con, $booking_query);
$booking_stats = ['approved_count' => 0, 'pending_count' => 0, 'rejected_count' => 0];
if ($booking_result) {
    $booking_stats = mysqli_fetch_assoc($booking_result);
}

// Fetch recent bookings
$recent_bookings_query = "SELECT b.*, m.useremail, m.userphone 
                         FROM booking b
                         JOIN mainuser m ON b.username = m.username
                         WHERE b.pid = '$pid'
                         ORDER BY b.bid DESC LIMIT 5";
$recent_bookings_result = mysqli_query($con, $recent_bookings_query);
$recent_bookings = [];
if ($recent_bookings_result && mysqli_num_rows($recent_bookings_result) > 0) {
    while ($row = mysqli_fetch_assoc($recent_bookings_result)) {
        $recent_bookings[] = $row;
    }
}

// Fetch room information for property name display
$room_query = "SELECT * FROM addroom WHERE pid = '$pid'";
$room_result = mysqli_query($con, $room_query);
$room_row = [];
if ($room_result && mysqli_num_rows($room_result) > 0) {
    $room_row = mysqli_fetch_assoc($room_result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Find Your Space</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/css/multi-select-tag.css">
    <style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
        --sidebar-bg: #f8f9fa;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
    }

    /* Navigation */
    .navbar {
        background-color: var(--primary-color);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 0.8rem 1rem;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
    }

    .navbar-brand {
        font-weight: 700;
        color: white !important;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
    }

    .navbar-brand i {
        margin-right: 10px;
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.85) !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.3s;
    }

    .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }

    .nav-link.active {
        color: white !important;
        font-weight: bold;
    }

    /* Main Content */
    .main-container {
        max-width: 1200px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    .dashboard-header {
        padding: 30px;
        background: var(--sidebar-bg);
        border-bottom: 1px solid #e0e0e0;
    }

    .dashboard-header h1 {
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .section-title {
        color: var(--primary-color);
        border-bottom: 2px solid var(--secondary-color);
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    /* Custom Card Styles */
    .custom-card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s;
        border-left: 4px solid var(--secondary-color);
    }

    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .custom-card .card-icon {
        font-size: 2rem;
        color: var(--secondary-color);
    }

    .custom-card .card-title {
        color: var(--primary-color);
        font-weight: 600;
    }

    .custom-card .card-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark-color);
    }

    /* Status Badges */
    .badge-pending {
        background-color: #ffc107;
        color: #212529;
    }

    .badge-approved {
        background-color: #28a745;
        color: white;
    }

    .badge-rejected {
        background-color: #dc3545;
        color: white;
    }

    /* Table Styles */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background-color: var(--primary-color);
        color: white;
        padding: 12px 15px;
        text-align: left;
    }

    .custom-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
    }

    .custom-table tr:hover {
        background-color: #f5f5f5;
    }

    /* Button Styles */
    .btn-view {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-view:hover {
        background-color: #2980b9;
        color: white;
    }

    /* Sidebar styles */
    .sidebar {
        position: fixed;
        top: 56px; /* Height of navbar */
        left: 0;
        bottom: 0;
        width: 250px;
        z-index: 1020;
        padding: 20px 0;
        background-color: #2c3e50;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow-y: auto;
        transition: all 0.3s ease;
        transform: translateX(-100%);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .sidebar-nav {
        padding: 0;
        margin: 0;
        list-style: none;
    }
    
    .sidebar-nav .nav-item {
        margin-bottom: 5px;
    }
    
    .sidebar-nav .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .sidebar-nav .nav-link:hover {
        color: white;
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-nav .nav-link.active {
        color: white;
        background-color: var(--secondary-color);
    }
    
    .sidebar-nav .nav-link i {
        margin-right: 10px;
        font-size: 1.1rem;
    }
    
    .main-content {
        margin-left: 0;
        margin-top: 56px; /* Height of navbar */
        padding: 20px;
        transition: all 0.3s ease;
    }
    
    /* When sidebar is active on desktop */
    @media (min-width: 992px) {
        .sidebar {
            transform: translateX(0);
        }
        
        .main-content {
            margin-left: 250px;
        }
    }
    
    /* Toggle button for mobile */
    .sidebar-toggle {
        display: none;
        position: fixed;
        top: 10px;
        left: 10px;
        z-index: 1050;
        background: var(--secondary-color);
        color: white;
        border: none;
        border-radius: 5px;
        padding: 8px 12px;
        font-size: 1.2rem;
    }
    
    @media (max-width: 992px) {
        .sidebar-toggle {
            display: block;
        }
        
        .navbar-brand {
            margin-left: 40px;
        }
    }
    
    /* Overlay for mobile sidebar */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        display: none;
        transition: all 0.3s ease;
    }
    
    .sidebar-overlay.active {
        display: block;
    }

    /* Activity Feed Styles */
    .activity-item {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .activity-item:last-child {
        border-bottom: none;
    }
    .activity-badge {
        margin-right: 10px;
    }
    .activite-label {
        color: #666;
        font-size: 0.8rem;
        min-width: 60px;
    }
    .activity-content {
        flex: 1;
    }

    /* Quick Actions */
    .quick-actions .btn {
        margin-bottom: 10px;
        width: 100%;
    }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-home"></i> Find Your Space
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
                            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo htmlspecialchars($fname); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                            <li class="dropdown-header">
                                <h6><?php echo htmlspecialchars($fname); ?></h6>
                                <span><?php echo isset($room_row['pname']) ? htmlspecialchars($room_row['pname']) : 'Property Owner'; ?></span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="logout.php">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Sign Out</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link active" href="owner_page.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="owner_view.php">
                    <i class="fas fa-eye"></i>
                    <span>View and Update Property</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="bookings.php">
                    <i class="fas fa-calendar-check"></i>
                    <span>See Bookings</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="addmap.php">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Add Map</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Overlay for mobile sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Content -->
        <div class="main-container">
            <div class="dashboard-header">
                <h1>Owner Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($fname); ?>!</p>
            </div>

            <div class="row mt-4">
                <!-- Properties Card -->
                <div class="col-md-4">
                    <div class="card custom-card">
                        <div class="card-body">
                            <h5 class="card-title">Properties</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div>
                                    <h2 class="card-value"><?php echo $property_count; ?></h2>
                                    <span class="text-muted">Total Properties</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Bookings Card -->
                <div class="col-md-4">
                    <div class="card custom-card">
                        <div class="card-body">
                            <h5 class="card-title">Approved Bookings</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h2 class="card-value"><?php echo $booking_stats['approved_count']; ?></h2>
                                    <span class="text-muted">Confirmed Tenants</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Bookings Card -->
                <div class="col-md-4">
                    <div class="card custom-card">
                        <div class="card-body">
                            <h5 class="card-title">Pending Requests</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div>
                                    <h2 class="card-value"><?php echo $booking_stats['pending_count']; ?></h2>
                                    <span class="text-muted">Waiting Approval</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="row mt-4">
                <div class="col-lg-8">
                    <div class="card custom-card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Booking Requests</h5>
                            <?php if (!empty($recent_bookings)): ?>
                                <div class="table-responsive">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Booking ID</th>
                                                <th>Tenant Name</th>
                                                <th>Join Date</th>
                                                <th>Duration</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_bookings as $booking): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($booking['bid']); ?></td>
                                                    <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($booking['joindate']); ?></td>
                                                    <td><?php echo htmlspecialchars($booking['duration']); ?></td>
                                                    <td>
                                                        <span class="badge 
                                                            <?php 
                                                            switch($booking['status']) {
                                                                case 'Pending': echo 'badge-pending'; break;
                                                                case 'Approved': echo 'badge-approved'; break;
                                                                case 'Rejected': echo 'badge-rejected'; break;
                                                            }
                                                            ?>">
                                                            <?php echo htmlspecialchars($booking['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="bookings.php" class="btn btn-sm btn-view">View</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No recent booking requests found.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="col-lg-4">
                    <!-- Recent Activity -->
                    <div class="card custom-card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Activity</h5>
                            <div class="activity">
                                <?php if (!empty($recent_bookings)): ?>
                                    <?php foreach ($recent_bookings as $booking): ?>
                                        <div class="activity-item d-flex">
                                            <div class="activite-label">
                                                <?php 
                                                    $booking_date = new DateTime($booking['joindate']);
                                                    echo $booking_date->format('M j');
                                                ?>
                                            </div>
                                            <i class='fas fa-circle activity-badge 
                                                <?php 
                                                switch($booking['status']) {
                                                    case 'Pending': echo 'text-warning'; break;
                                                    case 'Approved': echo 'text-success'; break;
                                                    case 'Rejected': echo 'text-danger'; break;
                                                }
                                                ?> 
                                                align-self-start'></i>
                                            <div class="activity-content">
                                                <?php echo htmlspecialchars($booking['username']); ?> 
                                                <span class="text-lowercase"><?php echo $booking['status']; ?></span> booking 
                                                <a href="bookings.php" class="fw-bold text-dark">#<?php echo $booking['bid']; ?></a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3">
                                        <p class="text-muted">No recent activity</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card custom-card mt-4">
                        <div class="card-body">
                            <h5 class="card-title">Quick Actions</h5>
                            <div class="quick-actions">
                                <a href="owner_view.php" class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>Update Property
                                </a>
                                <a href="bookings.php" class="btn btn-success">
                                    <i class="fas fa-calendar-check me-2"></i>View Bookings
                                </a>
                                <a href="addmap.php" class="btn btn-info">
                                    <i class="fas fa-map-marked-alt me-2"></i>Edit Location
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar toggle functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.querySelector('.main-content');

            // Toggle sidebar when button is clicked
            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            // Close sidebar when clicking on overlay
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    const isClickInsideSidebar = sidebar.contains(e.target);
                    const isClickOnToggle = sidebarToggle.contains(e.target);
                    
                    if (!isClickInsideSidebar && !isClickOnToggle) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                    }
                }
            });

            // Close sidebar when clicking a nav link (for mobile)
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.add('active');
                    sidebarOverlay.classList.remove('active');
                } else {
                    sidebar.classList.remove('active');
                }
            });

            // Initialize sidebar state based on screen size
            if (window.innerWidth >= 992) {
                sidebar.classList.add('active');
            } else {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>