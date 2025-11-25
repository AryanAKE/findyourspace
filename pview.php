<?php
session_start(); // Start session at the beginning

// Check if the form is submitted using POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the property ID (pid) from the form
    $pid = $_POST['pid'];

    // Remove "Property/" prefix if it exists
    $pid = str_replace("Property/", "", $pid);

    // Add the "Property/" prefix back to match the database format
    $pid = "Property/" . $pid;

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
        echo 'Error connecting to the database: ' . $ex->getMessage();
        exit;
    }

    // Fetch room details from the database
    
    $query = "SELECT * FROM `addowner` 
              INNER JOIN `addroom` ON addowner.pid = addroom.pid 
              INNER JOIN `photo` ON addroom.pid = photo.pid 
              WHERE addowner.pid = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $pid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Check if a room was found
    if (!$row) {
        echo "No room found with this ID.";
        exit;
    }
} else {
    // If the form is not submitted, redirect to the homepage or show an error
    header("Location: view.php");
    exit;
}

// Store property ID in session for booking
$_SESSION['booking_pid'] = $pid;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['pname']); ?> | Find Your Space</title>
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

    /* Profile Icon Styles */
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

    .property-container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 20px;
    }

    .property-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .property-title {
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

    .property-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
    }

    @media (min-width: 768px) {
        .property-grid {
            grid-template-columns: 2fr 1fr;
        }
    }

    .gallery {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        height: 500px;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .gallery-img.active {
        display: block;
    }

    .gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 20px;
    }

    .gallery-btn {
        background: rgba(255, 255, 255, 0.7);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .gallery-btn:hover {
        background: rgba(255, 255, 255, 0.9);
    }

    .gallery-dots {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
    }

    .gallery-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.3s;
    }

    .gallery-dot.active {
        background: rgba(255, 255, 255, 0.9);
    }

    .property-details {
        background: #f8f8f8;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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

    .amenities {
        margin: 25px 0;
    }

    .amenities-title {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: var(--dark-color);
    }

    .amenities-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .amenity {
        background: #fff;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        color: var(--dark-color);
        border: 1px solid #eee;
    }

    .action-btns {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .btn {
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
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

    .property-features {
        margin-top: 30px;
        background: #f8f8f8;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        padding: 10px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .feature-icon {
        margin-right: 10px;
        color: var(--secondary-color);
    }

    .reviews-section {
        margin-top: 50px;
        padding: 30px;
        background: #f8f8f8;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        font-size: 1.8rem;
        margin-bottom: 20px;
        color: var(--dark-color);
        text-align: center;
    }

    .reviews-container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    @media (min-width: 768px) {
        .reviews-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .review-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .review-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .review-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
        color: var(--primary-color);
    }

    .review-name {
        font-weight: bold;
        margin-bottom: 5px;
        color: var(--dark-color);
    }

    .review-date {
        font-size: 0.8rem;
        color: #718096;
    }

    .review-stars {
        color: #f6ad55;
        margin-bottom: 10px;
    }

    .review-text {
        color: #4a5568;
        line-height: 1.5;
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

    @media (max-width: 768px) {
        .property-grid {
            grid-template-columns: 1fr;
        }
        
        .gallery {
            height: 350px;
        }
        
        .reviews-container {
            grid-template-columns: 1fr;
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#explore">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="view.php">Find Accommodation</a>
                    </li>
                </ul>

                <div class="ms-3 dropdown">
                    <?php if (isset($_SESSION['loggedin'])): ?>
                        <a class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#"
                            id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="profile-icon bg-success">
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            </div>
                            <span class="username-text"><?php echo $_SESSION['username']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="?logout=true"><i
                                        class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    <?php else: ?>
                        <a href="index.php#login" class="nav-link d-flex align-items-center">
                            <i class="fas fa-user me-1"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Property Details -->
    <main class="property-container">
        <div class="property-header">
            <h1 class="property-title"><?php echo htmlspecialchars($row['pname']); ?></h1>
            <div class="property-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo htmlspecialchars($row['faddress']); ?></span>
            </div>
        </div>

        <div class="property-grid">
            <!-- Gallery -->
            <div class="gallery">
                <img src="upload/<?php echo htmlspecialchars($row['photo1']); ?>" alt="Property Image 1" class="gallery-img active">
                <img src="upload/<?php echo htmlspecialchars($row['photo2']); ?>" alt="Property Image 2" class="gallery-img">
                <img src="upload/<?php echo htmlspecialchars($row['photo3']); ?>" alt="Property Image 3" class="gallery-img">
                <img src="upload/<?php echo htmlspecialchars($row['photo4']); ?>" alt="Property Image 4" class="gallery-img">
                
                <div class="gallery-nav">
                    <button class="gallery-btn" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
                    <button class="gallery-btn" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
                </div>
                
                <div class="gallery-dots">
                    <div class="gallery-dot active" onclick="goToSlide(0)"></div>
                    <div class="gallery-dot" onclick="goToSlide(1)"></div>
                    <div class="gallery-dot" onclick="goToSlide(2)"></div>
                    <div class="gallery-dot" onclick="goToSlide(3)"></div>
                </div>
            </div>

            <!-- Property Info -->
            <div class="property-details">
                <div class="price-section">
                    <span class="price">₹<?php echo htmlspecialchars($row['mamount']); ?></span>
                    <span class="price-period">/month</span>
                </div>
                
                <div class="details-list">
                    <div class="detail-item">
                        <i class="fas fa-bed detail-icon"></i>
                        <span><?php echo htmlspecialchars($row['troom']); ?> Total Rooms</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-door-open detail-icon"></i>
                        <span><?php echo htmlspecialchars($row['aroom']); ?> Available Rooms</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-home detail-icon"></i>
                        <span><?php echo htmlspecialchars($row['htype']); ?> Type</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-lock detail-icon"></i>
                        <span>Security: ₹<?php echo htmlspecialchars($row['samount']); ?></span>
                    </div>
                </div>
                
                <div class="amenities">
                    <h3 class="amenities-title">Amenities</h3>
                    <div class="amenities-list">
                        <?php 
                        $amenities = !empty($row['amenities']) ? explode(',', $row['amenities']) : [];
                        foreach ($amenities as $amenity) {
                            echo '<span class="amenity">' . htmlspecialchars(trim($amenity)) . '</span>';
                        }
                        if (empty($amenities)) {
                            echo '<span class="amenity">No amenities listed</span>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="action-btns">
    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <a href="userbooking.php?pid=<?php echo urlencode($pid); ?>" class="btn btn-primary">Book Now</a>
    <?php else: ?>
        <a href="index.php#login" class="btn btn-primary">Login to Book</a>
    <?php endif; ?>
    <button class="btn btn-secondary">Contact Owner</button>
</div>
            </div>
        </div>

        <!-- Property Features -->
        <div class="property-features">
            <h2 class="section-title">Property Details</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-venus-mars feature-icon"></i>
                    <span>Gender: <?php echo htmlspecialchars($row['gender']); ?></span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-building feature-icon"></i>
                    <span>Property Type: <?php echo htmlspecialchars($row['ptype']); ?></span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-couch feature-icon"></i>
                    <span>Furnishing: <?php echo htmlspecialchars($row['ftype']); ?></span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-map-marked-alt feature-icon"></i>
                    <span>Location: <?php echo htmlspecialchars($row['city'] . ', ' . $row['district'] . ', ' . $row['state']); ?></span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-map-pin feature-icon"></i>
                    <span>PIN Code: <?php echo htmlspecialchars($row['pin_code']); ?></span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-landmark feature-icon"></i>
                    <span>Landmark: <?php echo htmlspecialchars($row['landmark']); ?></span>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="reviews-section">
            <h2 class="section-title">Tenant Reviews</h2>
            <div class="reviews-container">
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">R</div>
                        <div>
                            <div class="review-name">Rahul Sharma</div>
                            <div class="review-date">March 15, 2023</div>
                        </div>
                    </div>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">Great place to live! The owner is very responsive and the amenities are well maintained. Highly recommend this property.</p>
                </div>
                
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">P</div>
                        <div>
                            <div class="review-name">Priya Patel</div>
                            <div class="review-date">January 5, 2023</div>
                        </div>
                    </div>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                    <p class="review-text">Nice property with good location. The only issue was occasional water problem, but the owner was quick to fix it.</p>
                </div>
                
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">A</div>
                        <div>
                            <div class="review-name">Amit Singh</div>
                            <div class="review-date">November 22, 2022</div>
                        </div>
                    </div>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="review-text">Very spacious rooms and good neighborhood. Maintenance could be slightly better but overall a good experience.</p>
                </div>
                
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">S</div>
                        <div>
                            <div class="review-name">Sneha Gupta</div>
                            <div class="review-date">September 10, 2022</div>
                        </div>
                    </div>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">Absolutely loved my stay here! The property is exactly as described and the owner is very helpful. Would definitely rent again.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4"><img src="images/Logo2.png" alt="Logo" height="30"> Find Your Space</h5>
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
                        <a href="#" class="mb-2"><img src="images/googleplay.webp" alt="Google Play"
                                class="img-fluid"></a>
                        <a href="#"><img src="images/applestore.png" alt="App Store" class="img-fluid"></a>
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
        // Image Gallery Functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.gallery-img');
        const dots = document.querySelectorAll('.gallery-dot');
        
        function showSlide(index) {
            // Hide all slides
            slides.forEach(slide => {
                slide.classList.remove('active');
            });
            
            // Remove active class from all dots
            dots.forEach(dot => {
                dot.classList.remove('active');
            });
            
            // Show the selected slide
            slides[index].classList.add('active');
            
            // Activate the corresponding dot
            dots[index].classList.add('active');
            
            // Update current slide
            currentSlide = index;
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }
        
        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }
        
        function goToSlide(index) {
            showSlide(index);
        }
        
        // Auto-advance slides every 5 seconds
        setInterval(nextSlide, 5000);

        // Handle logout if requested
        <?php if (isset($_GET['logout'])): ?>
            fetch('logout.php')
                .then(response => window.location.href = 'index.php');
        <?php endif; ?>
    </script>
</body>
</html>