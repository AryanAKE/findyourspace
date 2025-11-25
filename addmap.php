<?php
session_start();

// Redirect to login if user is not logged in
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

if (!$user_result || mysqli_num_rows($user_result) === 0) {
    die("User not found.");
}

$user_row = mysqli_fetch_assoc($user_result);
$fname = $user_row['fname']; // Assuming 'fname' is the column for the user's full name

// Fetch the PG ID dynamically for the logged-in user
$pg_query = "SELECT pid FROM addowner WHERE email = '$email' LIMIT 1";
$pg_result = mysqli_query($con, $pg_query);

if (!$pg_result || mysqli_num_rows($pg_result) === 0) {
    die("PG not found for this owner.");
}

$pg_row = mysqli_fetch_assoc($pg_result);
$pid = $pg_row['pid'];

// Fetch room information
$room_query = "SELECT * FROM addroom WHERE id = '$pid'";
$room_result = mysqli_query($con, $room_query);

if (!$room_result) {
    die("Query failed: " . mysqli_error($con));
}

$room_row = mysqli_num_rows($room_result) > 0 ? mysqli_fetch_assoc($room_result) : null;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];

    // Update the room's location in the database
    $sql = "UPDATE addroom SET latitude=?, longitude=? WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ddi", $latitude, $longitude, $pid);

    if ($stmt->execute()) {
        echo "Location saved!";
    } else {
        echo "Error saving location: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Space</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS -->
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
        font-family: 'Poppins', sans-serif;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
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

    /* Map Section */
    #map {
        height: 500px;
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
        border: 1px solid #e0e0e0;
    }

    .search-container {
        margin-bottom: 20px;
    }

    #location {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        outline: none;
        transition: all 0.3s;
    }

    #location:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }

    .pagetitle {
        margin-bottom: 30px;
        color: var(--primary-color);
    }

    .section {
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: 1px solid #e0e0e0;
        margin-bottom: 20px;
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
        background-color: var(--primary-color);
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
        transition: all 0.3s;
    }
    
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
    
    @media (max-width: 991.98px) {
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
        z-index: 1010;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .breadcrumb {
        background-color: transparent;
        padding: 0;
    }

    .breadcrumb-item.active {
        color: var(--secondary-color);
        font-weight: 500;
    }
    </style>
    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAIZJfblCjZmpx79ZqO5IjaVnuHwNyQGAg&libraries=places"></script>
</head>
<body onload="initMap()">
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
                <a class="nav-link" href="owner_view.php">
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
                <a class="nav-link active" href="addmap.php">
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
        <div class="pagetitle">
            <h1>Add Map</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="owner_page.php">Home</a></li>
                    <li class="breadcrumb-item active">Add Map</li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <h3 class="section-title">Select PG Location</h3>
            <div class="search-container">
                <input id="location" type="text" placeholder="Search location" class="form-control">
                <button type="button" class="btn btn-primary mt-2" onclick="searchLocation()">Search</button>
            </div>
            <div id="map"></div>
            <form action="addmap.php" method="POST">
                <input type="hidden" id="latitude" name="latitude">
                <input type="hidden" id="longitude" name="longitude">
                <button type="submit" class="btn btn-primary mt-3">Save Location</button>
            </form>
        </section>
    </div>

    <!-- Google Maps Script -->
    <script>
        let map, marker;

        function initMap() {
            let defaultLocation = { lat: 26.745, lng: 94.204 }; // Default location

            map = new google.maps.Map(document.getElementById("map"), {
                center: defaultLocation,
                zoom: 15,
            });

            marker = new google.maps.Marker({
                position: defaultLocation,
                map: map,
                draggable: true,
            });

            // Update lat & lng when marker is dragged
            marker.addListener("dragend", function () {
                document.getElementById("latitude").value = marker.getPosition().lat();
                document.getElementById("longitude").value = marker.getPosition().lng();
            });

            // Add click event listener to the map
            map.addListener("click", function (event) {
                placeMarker(event.latLng);
            });

            // Autocomplete for location search
            let input = document.getElementById("location");
            let autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.bindTo("bounds", map);

            autocomplete.addListener("place_changed", function () {
                let place = autocomplete.getPlace();
                if (!place.geometry) return;

                placeMarker(place.geometry.location);
            });
        }

        // Function to place a marker at a specific location
        function placeMarker(location) {
            if (marker) {
                marker.setPosition(location);
            } else {
                marker = new google.maps.Marker({
                    position: location,
                    map: map,
                    draggable: true,
                });
            }
            map.setCenter(location);
            document.getElementById("latitude").value = location.lat();
            document.getElementById("longitude").value = location.lng();
        }

        // Function to search for a location
        function searchLocation() {
            let input = document.getElementById("location");
            let geocoder = new google.maps.Geocoder();

            geocoder.geocode({ address: input.value }, function (results, status) {
                if (status === "OK") {
                    let location = results[0].geometry.location;
                    placeMarker(location);
                } else {
                    alert("Location not found: " + status);
                }
            });
        }

        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 992) {
                    const isClickInsideSidebar = sidebar.contains(event.target);
                    const isClickOnToggle = sidebarToggle.contains(event.target);
                    
                    if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                    }
                }
            });

            // Close sidebar when window is resized to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.add('active');
                    sidebarOverlay.classList.remove('active');
                } else {
                    sidebar.classList.remove('active');
                }
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>