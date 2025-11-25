<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php#login");
    exit;
}

// Database connection details
$host = "localhost";
$user = "root";
$password = "";
$database = "findyourspace";

// Enable error reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Connect to the database
    $con = mysqli_connect($host, $user, $password, $database);
} catch (Exception $ex) {
    die('Error connecting to the database: ' . $ex->getMessage());
}

// Initialize variables
$property = [];
$success_message = '';
$error_message = '';
$existing_booking = null;
$has_active_booking = false;
$pid = isset($_GET['pid']) ? $_GET['pid'] : '';

// Check if user has any active booking (Pending or Approved)
$check_active_booking = "SELECT * FROM `booking` WHERE username = ? AND (status = 'Pending' OR status = 'Approved')";
$stmt = $con->prepare($check_active_booking);
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$active_booking_result = $stmt->get_result();
$has_active_booking = $active_booking_result->num_rows > 0;

// Check if property ID is provided
if (!empty($pid)) {
    // Remove "Property/" prefix if it exists
    $pid = str_replace("Property/", "", $pid);
    
    // Add the "Property/" prefix back to match the database format
    $pid = "Property/" . $pid;
    
    // Fetch property details
    $query = "SELECT * FROM `addowner` 
              INNER JOIN `addroom` ON addowner.pid = addroom.pid 
              INNER JOIN `photo` ON addroom.pid = photo.pid 
              WHERE addowner.pid = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $pid);
    $stmt->execute();
    $result = $stmt->get_result();
    $property = $result->fetch_assoc();
    
    if (!$property) {
        $error_message = "No property found with this ID.";
    }
    
    // Check if user already has a booking for this specific property
    $booking_query = "SELECT * FROM `booking` WHERE pid = ? AND username = ?";
    $stmt = $con->prepare($booking_query);
    $stmt->bind_param("ss", $pid, $_SESSION['username']);
    $stmt->execute();
    $booking_result = $stmt->get_result();
    $existing_booking = $booking_result->fetch_assoc();
} else {
    $error_message = "No property ID specified.";
}

// Handle cancel booking request
if (isset($_GET['cancel_booking'])) {
    $bid = $_GET['cancel_booking'];
    
    // Delete the booking
    $delete_query = "DELETE FROM `booking` WHERE bid = ? AND username = ?";
    $stmt = $con->prepare($delete_query);
    $stmt->bind_param("ss", $bid, $_SESSION['username']);
    
    if ($stmt->execute()) {
        $success_message = "Booking cancelled successfully!";
        // Clear the existing booking to force a refresh of the data
        $existing_booking = null;
        $has_active_booking = false;
        // Re-run the active booking check
        $check_active_booking = "SELECT * FROM `booking` WHERE username = ? AND (status = 'Pending' OR status = 'Approved')";
        $stmt = $con->prepare($check_active_booking);
        $stmt->bind_param("s", $_SESSION['username']);
        $stmt->execute();
        $active_booking_result = $stmt->get_result();
        $has_active_booking = $active_booking_result->num_rows > 0;
    } else {
        $error_message = "Error cancelling booking: " . $con->error;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    if ($has_active_booking) {
        $error_message = "You already have an active booking. Please cancel your current booking before making a new one.";
    } else {
        // Validate inputs
        $pid = $_POST['pid'];
        $username = $_POST['username'];
        $joindate = $_POST['check_in'];
        $duration = $_POST['duration'];
        $ucomment = $_POST['ucomment'];
        $status = "Pending"; // Default status
        
        // Insert booking into database
        $insert_query = "INSERT INTO `booking` (pid, username, joindate, duration, ucomment, status) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($insert_query);
        $stmt->bind_param("ssssss", $pid, $username, $joindate, $duration, $ucomment, $status);
        
        if ($stmt->execute()) {
            $success_message = "Booking request submitted successfully!";
            // Refresh to show the new booking by reloading the same page
          
        } else {
            $error_message = "Error submitting booking request: " . $con->error;
        }
    }
}

// Helper function to safely display values
function safeDisplay($value, $default = 'Not available') {
    if (!isset($value)) {
        return htmlspecialchars($default);
    }
    return htmlspecialchars($value);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo safeDisplay($property['pname'] ?? 'Property'); ?> | Find Your Space</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.8rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
            margin-right: 8px;
        }

        .profile-icon:hover {
            transform: scale(1.1);
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
        }

        .dropdown-toggle .username-text {
            color: white;
            margin-left: 8px;
            transition: all 0.3s;
        }

        .dropdown-toggle:hover .username-text {
            color: var(--light-color);
        }

        .booking-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-title {
            font-size: 2.5rem;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .property-location {
            font-size: 1.2rem;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        @media (min-width: 992px) {
            .booking-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .property-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .property-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .price-section {
            margin-bottom: 20px;
        }

        .price {
            font-size: 2rem;
            color: var(--secondary-color);
            font-weight: bold;
        }

        .price-period {
            font-size: 1rem;
            color: #666;
        }

        .details-list {
            margin: 20px 0;
        }

        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .detail-icon {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .booking-form {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .btn-primary {
            background: var(--secondary-color);
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-secondary {
            background: var(--light-color);
            color: var(--dark-color);
        }

        .btn-secondary:hover {
            background: #d5dbdb;
        }

        .status-section {
            margin-top: 30px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .status-title {
            font-size: 1.5rem;
            color: var(--dark-color);
            margin: 0;
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-details {
            margin-top: 20px;
        }

        .status-row {
            display: flex;
            margin-bottom: 15px;
        }

        .status-label {
            font-weight: 600;
            color: var(--dark-color);
            min-width: 150px;
        }

        .status-value {
            flex: 1;
        }

        .status-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 8px 15px;
        }

        .footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 20px;
            margin-top: 50px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .footer-logo {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .footer-links h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: white;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: var(--secondary-color);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-links a {
            color: white;
            font-size: 1.2rem;
        }

        .alert {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .booking-grid {
                grid-template-columns: 1fr;
            }
            
            .status-row {
                flex-direction: column;
            }
            
            .status-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-home"></i> Find Your Space
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#explore">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="view.php">Find Accommodation</a>
                    </li>
                </ul>

                <div class="ms-3 dropdown">
                    <a class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#"
                        id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="profile-icon bg-success">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <span class="username-text"><?php echo safeDisplay($_SESSION['username']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="?logout=true"><i
                                    class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Booking Content -->
    <main class="booking-container">
        <div class="booking-header">
            <h1 class="booking-title">Book <?php echo safeDisplay($property['pname'] ?? 'Property'); ?></h1>
            <div class="property-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo safeDisplay($property['faddress'] ?? 'Address not available'); ?></span>
            </div>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo safeDisplay($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <?php echo safeDisplay($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($has_active_booking && !$existing_booking): ?>
            <div class="alert alert-warning">
                You already have an active booking for another property. Please cancel your current booking before making a new one.
            </div>
        <?php endif; ?>

        <div class="booking-grid">
            <!-- Property Summary -->
            <div class="property-card">
                <img src="upload/<?php echo safeDisplay($property['photo1'] ?? 'default.jpg'); ?>" alt="Property Image" class="property-image">
                
                <div class="price-section">
                    <span class="price">₹<?php echo safeDisplay($property['mamount'] ?? '0'); ?></span>
                    <span class="price-period">/month</span>
                </div>
                
                <div class="details-list">
                    <div class="detail-item">
                        <i class="fas fa-bed detail-icon"></i>
                        <span><?php echo safeDisplay($property['troom'] ?? '0'); ?> Total Rooms</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-door-open detail-icon"></i>
                        <span><?php echo safeDisplay($property['aroom'] ?? '0'); ?> Available Rooms</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-home detail-icon"></i>
                        <span><?php echo safeDisplay($property['htype'] ?? 'Property Type'); ?></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-lock detail-icon"></i>
                        <span>Security: ₹<?php echo safeDisplay($property['samount'] ?? '0'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Show booking form or status based on existing booking -->
            <?php if ($existing_booking): ?>
                <div class="status-section">
                    <div class="status-header">
                        <h2 class="status-title">Your Booking Status</h2>
                        <span class="status-badge status-<?php echo strtolower($existing_booking['status'] ?? 'pending'); ?>">
                            <?php echo safeDisplay($existing_booking['status'] ?? 'Pending'); ?>
                        </span>
                    </div>
                    
                    <div class="status-details">
                        <div class="status-row">
                            <div class="status-label">Booking ID:</div>
                            <div class="status-value"><?php echo safeDisplay($existing_booking['bid']); ?></div>
                        </div>
                        <div class="status-row">
                            <div class="status-label">Check-in Date:</div>
                            <div class="status-value"><?php echo safeDisplay($existing_booking['joindate']); ?></div>
                        </div>
                        <div class="status-row">
                            <div class="status-label">Duration:</div>
                            <div class="status-value"><?php echo safeDisplay($existing_booking['duration']); ?> months</div>
                        </div>
                        <div class="status-row">
                            <div class="status-label">Comments:</div>
                            <div class="status-value"><?php echo safeDisplay($existing_booking['ucomment'] ?: 'No comments'); ?></div>
                        </div>
                        <div class="status-row">
                            <div class="status-label">Booking Date:</div>
                            <div class="status-value"><?php echo safeDisplay($existing_booking['bdate'] ?? 'Not available'); ?></div>
                        </div>
                    </div>
                    
                    <div class="status-actions">
                        <?php if (($existing_booking['status'] ?? '') === 'Pending'): ?>
                            <a href="?pid=<?php echo str_replace("Property/", "", $pid); ?>&cancel_booking=<?php echo $existing_booking['bid']; ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times"></i> Cancel Request
                            </a>
                        <?php elseif (($existing_booking['status'] ?? '') === 'Approved'): ?>
                            <button class="btn btn-primary btn-sm" onclick="proceedToPayment()">
                                <i class="fas fa-credit-card"></i> Proceed to Payment
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php elseif (!$has_active_booking): ?>
                <form class="booking-form" method="POST" action="">
                    <input type="hidden" name="pid" value="<?php echo safeDisplay($property['pid'] ?? ''); ?>">
                    <input type="hidden" name="username" value="<?php echo safeDisplay($_SESSION['username'] ?? ''); ?>">
                    <div class="form-group">
                        <label class="form-label" for="check_in">Check-in Date</label>
                        <input type="date" class="form-control" id="check_in" name="check_in" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="duration">Duration (months)</label>
                        <select class="form-control" id="duration" name="duration" required>
                            <option value="">Select duration</option>
                            <option value="1">1 month</option>
                            <option value="3">3 months</option>
                            <option value="6">6 months</option>
                            <option value="12">12 months</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="ucomment">Comments (optional)</label>
                        <textarea class="form-control" id="ucomment" name="ucomment" rows="3"
                                  placeholder="Any special requests or questions for the owner"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="submit_booking" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Booking Request
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4"><i class="fas fa-home"></i> Find Your Space</h5>
                    <p>Your trusted platform for finding the perfect accommodation near colleges and workplaces.</p>
                    <div class="d-flex mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Company</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">About Us</a></li>
                        <li class="mb-2"><a href="#">Careers</a></li>
                        <li class="mb-2"><a href="#">For Partners</a></li>
                        <li class="mb-2"><a href="#">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#">Terms of Service</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Explore</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">News</a></li>
                        <li class="mb-2"><a href="#">Home Loans</a></li>
                        <li class="mb-2"><a href="#">Sitemap</a></li>
                        <li class="mb-2"><a href="#">International</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Download Our App</h5>
                    <p>Experience Find Your Space on mobile</p>
                    <div class="d-flex flex-column">
                        <a href="#" class="mb-2 btn btn-dark"><i class="fab fa-google-play me-2"></i> Google Play</a>
                        <a href="#" class="btn btn-dark"><i class="fab fa-apple me-2"></i> App Store</a>
                    </div>
                </div>
            </div>

            <hr class="mt-4 mb-3" style="border-color: rgba(255,255,255,0.1);">

            <div class="text-center">
                <p class="mb-0">&copy; 2023 Find Your Space. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function proceedToPayment() {
            alert('Redirecting to payment gateway...');
            // In a real application, you would redirect to a payment page
            // window.location.href = 'payment.php?booking_id=' + bookingId;
        }

        // Set minimum date for check-in (today)
        if (document.getElementById('check_in')) {
            document.getElementById('check_in').min = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>