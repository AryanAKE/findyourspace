<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

// Database connection
$con = mysqli_connect("localhost", "root", "", "findyourspace");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle booking status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $bid = mysqli_real_escape_string($con, $_POST['bid']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    
    $update_query = "UPDATE booking SET status = '$status' WHERE bid = '$bid'";
    
    if (mysqli_query($con, $update_query)) {
        $success_message = "Booking status updated successfully!";
    } else {
        $error_message = "Error updating booking status: " . mysqli_error($con);
    }
}

// Fetch all bookings for properties owned by the current owner
$email = $_SESSION['email'];
$owner_query = "SELECT pid FROM addowner WHERE email = '$email'";
$owner_result = mysqli_query($con, $owner_query);

$bookings = [];
if ($owner_result && mysqli_num_rows($owner_result) > 0) {
    $owner_row = mysqli_fetch_assoc($owner_result);
    $pid = $owner_row['pid'];
    
    // Get all bookings for this property
    $booking_query = "SELECT b.*, m.useremail, m.userphone 
                      FROM booking b
                      JOIN mainuser m ON b.username = m.username
                      WHERE b.pid = '$pid'
                      ORDER BY b.bid DESC";
    $booking_result = mysqli_query($con, $booking_query);
    
    if ($booking_result && mysqli_num_rows($booking_result) > 0) {
        while ($booking_row = mysqli_fetch_assoc($booking_result)) {
            $bookings[] = $booking_row;
        }
    }
}

// Get owner name for display
$owner_name_query = "SELECT fname FROM addowner WHERE email = '$email'";
$owner_name_result = mysqli_query($con, $owner_name_query);
$owner_name = "Owner";
if ($owner_name_result && mysqli_num_rows($owner_name_result) > 0) {
    $owner_name_row = mysqli_fetch_assoc($owner_name_result);
    $owner_name = $owner_name_row['fname'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - Find Your Space</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

    .booking-header {
        padding: 30px;
        background: var(--sidebar-bg);
        border-bottom: 1px solid #e0e0e0;
    }

    .booking-header h1 {
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .section-title {
        color: var(--primary-color);
        border-bottom: 2px solid var(--secondary-color);
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .table-container {
        padding: 30px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: var(--primary-color);
        color: white;
        font-weight: 600;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    .status-pending {
        color: #e67e22;
        font-weight: 600;
    }

    .status-approved {
        color: #27ae60;
        font-weight: 600;
    }

    .status-rejected {
        color: #e74c3c;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 0.875rem;
    }

    .btn-approve {
        background-color: #27ae60;
        color: white;
    }

    .btn-reject {
        background-color: #e74c3c;
        color: white;
    }

    .btn-approve:hover {
        background-color: #219653;
    }

    .btn-reject:hover {
        background-color: #c0392b;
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

    /* Alert messages */
    .alert {
        margin: 20px;
        border-radius: 8px;
    }

    .no-bookings {
        padding: 30px;
        text-align: center;
        color: #666;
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
                            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo htmlspecialchars($owner_name); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                            <li class="dropdown-header">
                                <h6><?php echo htmlspecialchars($owner_name); ?></h6>
                                <span>Property Owner</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="owner_login.php">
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
                <a class="nav-link" href="owner_page.php">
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
                <a class="nav-link active" href="bookings.php">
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
        <!-- Booking Content -->
        <div class="main-container">
            <div class="booking-header">
                <h1>Booking Management</h1>
                <p>View and manage booking requests for your property</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <?php if (!empty($bookings)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Booking ID</th>
                                <th>Tenant Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Join Date</th>
                                <th>Duration</th>
                                <th>Comments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $index => $booking): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($booking['bid']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['useremail']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['userphone']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['joindate']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['duration']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['ucomment']); ?></td>
                                    <td class="<?php 
                                        switch($booking['status']) {
                                            case 'Pending': echo 'status-pending'; break;
                                            case 'Approved': echo 'status-approved'; break;
                                            case 'Rejected': echo 'status-rejected'; break;
                                        }
                                    ?>">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </td>
                                    <td>
                                        <?php if ($booking['status'] == 'Pending'): ?>
                                            <div class="action-buttons">
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="bid" value="<?php echo $booking['bid']; ?>">
                                                    <input type="hidden" name="status" value="Approved">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-approve">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                </form>
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="bid" value="<?php echo $booking['bid']; ?>">
                                                    <input type="hidden" name="status" value="Rejected">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-reject">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">No actions</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-bookings">
                        <h3>No booking requests found</h3>
                        <p>You don't have any booking requests for your property yet.</p>
                    </div>
                <?php endif; ?>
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