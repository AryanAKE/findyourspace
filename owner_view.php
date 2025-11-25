<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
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
    $fname = $user_row['fname']; // Assuming 'fname' is the column for the user's full name
} else {
    die("User not found.");
}

// Fetch room information
$pid = $_SESSION['pid'];
$room_query = "SELECT * FROM addroom WHERE pid = '$pid'";
$room_result = mysqli_query($con, $room_query);

if ($room_result && mysqli_num_rows($room_result) > 0) {
    $room_row = mysqli_fetch_assoc($room_result);
} else {
    die("Room information not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Property - Find Your Space</title>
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

    .property-header {
        padding: 30px;
        background: var(--sidebar-bg);
        border-bottom: 1px solid #e0e0e0;
    }

    .property-header h1 {
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .property-id {
        background: var(--secondary-color);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        display: inline-block;
        font-weight: bold;
    }

    .property-content {
        display: flex;
        flex-wrap: wrap;
    }

    .property-section {
        flex: 1;
        min-width: 300px;
        padding: 30px;
    }

    .section-title {
        color: var(--primary-color);
        border-bottom: 2px solid var(--secondary-color);
        padding-bottom: 10px;
        margin-bottom: 20px;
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

    .form-control[readonly] {
        background-color: #f8f9fa;
    }

    .radio-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .radio-option {
        display: flex;
        align-items: center;
    }

    .radio-option input {
        margin-right: 8px;
    }

    .btn {
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: bold;
        transition: all 0.3s;
        border: none;
    }

    .btn-primary {
        background-color: var(--secondary-color);
    }

    .btn-primary:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 10px;
        border: none;
    }

    .modal-header {
        background-color: var(--primary-color);
        color: white;
        border-bottom: none;
    }

    .modal-title {
        font-weight: 600;
    }

    .modal-body {
        padding: 30px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .property-content {
            flex-direction: column;
        }
        
        .property-section {
            padding: 20px;
        }
    }

    /* Amenities Select Styling - Matching Room Registration Page */
    .add_amenities {
        margin-bottom: 15px;
    }

    .multiselect-dropdown {
        width: 100% !important;
        border: 1px solid #ddd !important;
        border-radius: 8px !important;
        padding: 8px !important;
        min-height: 45px;
    }

    .multiselect-dropdown .dropdown-btn {
        border: none !important;
        padding: 6px 10px !important;
        font-size: 0.9rem;
    }

    .multiselect-dropdown .dropdown-list {
        border-radius: 8px !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
        border: 1px solid #ddd !important;
        margin-top: 5px !important;
    }

    .multiselect-dropdown .dropdown-list .item {
        padding: 8px 12px !important;
        font-size: 0.9rem;
    }

    .multiselect-dropdown .dropdown-list .item:hover {
        background-color: #f0f8ff !important;
    }

    /* Changed text color to black in selected items */
    .multiselect-dropdown .dropdown-btn .selected-item {
        background: var(--secondary-color) !important;
        color: #000 !important; /* Changed from white to black */
        border-radius: 4px !important;
        padding: 2px 8px !important;
        margin: 2px !important;
        font-size: 0.8rem !important;
    }

    .multiselect-dropdown .dropdown-btn .selected-item a {
        color: #000 !important; /* Changed from white to black */
    }

    /* Input Row Styling */
    .input-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .input-row .add_detials {
        flex: 1;
    }

    /* Pricing Section */
    .room_price {
        position: relative;
    }

    .prefix {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 500;
        font-size: 0.9rem;
        z-index: 2;
    }

    .room_price input {
        padding-left: 30px;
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
                                <span><?php echo htmlspecialchars($room_row['pname']); ?></span>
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
                <a class="nav-link active" href="owner_view.php">
                    <i class="fas fa-eye"></i>
                    <span>View and Update Property</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="bookings.php">
                    <i class="fas fa-eye"></i>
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
        <!-- Property Content -->
        <div class="main-container">
            <div class="property-header">
                <h1><?php echo htmlspecialchars($room_row['pname']); ?></h1>
                <span class="property-id">Property ID: <?php echo htmlspecialchars($room_row['pid']); ?></span>
            </div>

            <div class="property-content">
                <div class="property-section">
                    <h3 class="section-title">Property Address</h3>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($fname); ?>" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($room_row['state']); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">District</label>
                                <input type="text" name="district" class="form-control" value="<?php echo htmlspecialchars($room_row['district']); ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($room_row['city']); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pin Code</label>
                                <input type="number" name="pin_code" class="form-control" value="<?php echo htmlspecialchars($room_row['pin_code']); ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Landmark</label>
                        <input type="text" name="landmark" class="form-control" value="<?php echo htmlspecialchars($room_row['landmark']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" style="height: 100px;" readonly><?php echo htmlspecialchars($room_row['faddress']); ?></textarea>
                    </div>
                </div>

                <div class="property-section">
                    <h3 class="section-title">Property Details</h3>
                    
                    <div class="form-group">
                        <label class="form-label">Gender Preference</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="gender" name="gender" value="Male" <?php echo ($room_row['gender'] == 'Male') ? 'checked' : ''; ?> disabled>
                                <label for="gender">Male</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="gender" name="gender" value="Female" <?php echo ($room_row['gender'] == 'Female') ? 'checked' : ''; ?> disabled>
                                <label for="gender">Female</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="gender" name="gender" value="Co-living" <?php echo ($room_row['gender'] == 'Co-living') ? 'checked' : ''; ?> disabled>
                                <label for="gender">Co-Living</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Accommodation Type</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="htype" name="htype" value="Apartment" <?php echo ($room_row['htype'] == 'Apartment') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Apartment</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="htype" name="htype" value="Independent Floor" <?php echo ($room_row['htype'] == 'Independent Floor') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Independent Floor</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="htype" name="htype" value="Independent House" <?php echo ($room_row['htype'] == 'Independent House') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Independent House</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="htype" name="htype" value="Attached Room" <?php echo ($room_row['htype'] == 'Attached Room') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Attached Room</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Total Rooms</label>
                                <input type="number" name="troom" class="form-control" value="<?php echo htmlspecialchars($room_row['troom']); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Available Rooms</label>
                                <input type="number" name="aroom" class="form-control" value="<?php echo htmlspecialchars($room_row['aroom']); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Occupied Rooms</label>
                                <input type="number" name="oroom" class="form-control" value="<?php echo htmlspecialchars($room_row['oroom']); ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Furnish Type</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="ftype" name="ftype" value="Unfurnished" <?php echo ($room_row['ftype'] == 'Unfurnished') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Unfurnished</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="ftype" name="ftype" value="Semi-Furnished" <?php echo ($room_row['ftype'] == 'Semi-Furnished') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Semi-Furnished</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="ftype" name="ftype" value="Fully Furnished" <?php echo ($room_row['ftype'] == 'Fully Furnished') ? 'checked' : ''; ?> disabled>
                                <label for="housetype">Fully Furnished</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Amenities</label>
                        <input type="text" id="selectedAmenities" class="form-control" value="<?php echo htmlspecialchars($room_row['amenities']); ?>" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Monthly Amount</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" name="mamount" class="form-control" value="<?php echo htmlspecialchars($room_row['mamount']); ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Security Deposit</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" name="samount" class="form-control" value="<?php echo htmlspecialchars($room_row['samount']); ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Additional Bills</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" name="abills" class="form-control" value="<?php echo htmlspecialchars($room_row['abills']); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal">Update Property</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Modal -->
        <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateModalLabel">Update Property Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="updateForm" method="POST" action="update_property.php">
                            <!-- Property ID -->
                            <div class="form-group">
                                <label class="form-label">Property ID:</label>
                                <input type="text" class="form-control" name="pid" value="<?php echo htmlspecialchars($room_row['pid']); ?>" readonly>
                            </div>

                            <!-- Property Name -->
                            <div class="form-group">
                                <label class="form-label">Property Name:</label>
                                <input type="text" class="form-control" name="pname" value="<?php echo htmlspecialchars($room_row['pname']); ?>">
                            </div>

                            <!-- Address Section -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">State:</label>
                                        <input type="text" class="form-control" name="state" value="<?php echo htmlspecialchars($room_row['state']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">District:</label>
                                        <input type="text" class="form-control" name="district" value="<?php echo htmlspecialchars($room_row['district']); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">City:</label>
                                        <input type="text" class="form-control" name="city" value="<?php echo htmlspecialchars($room_row['city']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Pin Code:</label>
                                        <input type="number" class="form-control" name="pin_code" value="<?php echo htmlspecialchars($room_row['pin_code']); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Landmark:</label>
                                <input type="text" class="form-control" name="landmark" value="<?php echo htmlspecialchars($room_row['landmark']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Address:</label>
                                <textarea class="form-control" name="faddress" style="height: 100px;"><?php echo htmlspecialchars($room_row['faddress']); ?></textarea>
                            </div>

                            <!-- Gender -->
                            <div class="form-group">
                                <label class="form-label">Gender:</label>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="gender" id="modal_gender_male" value="Male" <?php echo ($room_row['gender'] == 'Male') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_gender_male">Male</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="gender" id="modal_gender_female" value="Female" <?php echo ($room_row['gender'] == 'Female') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_gender_female">Female</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="gender" id="modal_gender_coliving" value="Co-living" <?php echo ($room_row['gender'] == 'Co-living') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_gender_coliving">Co-Living</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Accommodation Type -->
                            <div class="form-group">
                                <label class="form-label">Accommodation Type:</label>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="htype" id="modal_htype_apartment" value="Apartment" <?php echo ($room_row['htype'] == 'Apartment') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_htype_apartment">Apartment</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="htype" id="modal_htype_independent_floor" value="Independent Floor" <?php echo ($room_row['htype'] == 'Independent Floor') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_htype_independent_floor">Independent Floor</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="htype" id="modal_htype_independent_house" value="Independent House" <?php echo ($room_row['htype'] == 'Independent House') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_htype_independent_house">Independent House</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="htype" id="modal_htype_attached_room" value="Attached Room" <?php echo ($room_row['htype'] == 'Attached Room') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_htype_attached_room">Attached Room</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Rooms -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Total Rooms:</label>
                                        <input type="number" class="form-control" name="troom" value="<?php echo htmlspecialchars($room_row['troom']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Available Rooms:</label>
                                        <input type="number" class="form-control" name="aroom" value="<?php echo htmlspecialchars($room_row['aroom']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Occupied Rooms:</label>
                                        <input type="number" class="form-control" name="oroom" value="<?php echo htmlspecialchars($room_row['oroom']); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Furnish Type -->
                            <div class="form-group">
                                <label class="form-label">Furnish Type:</label>
                                <div class="radio-group">
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="ftype" id="modal_ftype_unfurnished" value="Unfurnished" <?php echo ($room_row['ftype'] == 'Unfurnished') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_ftype_unfurnished">Unfurnished</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="ftype" id="modal_ftype_semi_furnished" value="Semi-Furnished" <?php echo ($room_row['ftype'] == 'Semi-Furnished') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_ftype_semi_furnished">Semi-Furnished</label>
                                    </div>
                                    <div class="radio-option">
                                        <input class="form-check-input" type="radio" name="ftype" id="modal_ftype_fully_furnished" value="Fully Furnished" <?php echo ($room_row['ftype'] == 'Fully Furnished') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="modal_ftype_fully_furnished">Fully Furnished</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Amenities - Updated to match room registration page -->
                            <div class="form-group">
                                <label class="form-label">Amenities:</label>
                                <div class="add_amenities">
                                    <select name="amenities[]" id="modal_amenities" multiple required>
                                        <?php
                                        $allAmenities = ["Geyser", "Bed", "Water Purifier", "Cupboard", "Dining Table", "AC", "Fridge", "Gas Pipeline", "Power Backup", "Pet Allowed"];
                                        $selectedAmenities = explode(', ', $room_row['amenities']);
                                        
                                        foreach ($allAmenities as $amenity) {
                                            $isSelected = in_array($amenity, $selectedAmenities) ? 'selected' : '';
                                            echo "<option value='$amenity' $isSelected>$amenity</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Monthly Amount:</label>
                                        <div class="room_price">
                                            <span class="prefix">Rs</span>
                                            <input type="number" class="form-control" name="mamount" value="<?php echo htmlspecialchars($room_row['mamount']); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Security Deposit:</label>
                                        <div class="room_price">
                                            <span class="prefix">Rs</span>
                                            <input type="number" class="form-control" name="samount" value="<?php echo htmlspecialchars($room_row['samount']); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Additional Bills:</label>
                                        <div class="room_price">
                                            <span class="prefix">Rs</span>
                                            <input type="number" class="form-control" name="abills" value="<?php echo htmlspecialchars($room_row['abills']); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="confirmUpdate">Confirm Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize multi-select for amenities in modal
            new MultiSelectTag('modal_amenities', {
                rounded: true,
                shadow: true,
                placeholder: 'Select amenities',
                tagColor: {
                    textColor: '#000',
                    backgroundColor: '#3498db'
                },
                onChange: function(values) {
                    console.log(values);
                }
            });

            // Handle form submission
            document.getElementById('confirmUpdate').addEventListener('click', function() {
                document.getElementById('updateForm').submit();
            });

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