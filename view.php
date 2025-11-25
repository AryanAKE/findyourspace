<?php

session_start();
$count = 0;

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "findyourspace";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $con = mysqli_connect($host, $user, $password, $database);
} catch (Exception $ex) {
    die('Database connection error: ' . $ex->getMessage());
}

// Initialize filter variables from POST data

$state = isset($_POST['state']) ? $_POST['state'] : '';
$district = isset($_POST['district']) ? $_POST['district'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : '';
$min_price = isset($_POST['min_price']) ? (int)$_POST['min_price'] : 4000;
$max_price = isset($_POST['max_price']) ? (int)$_POST['max_price'] : 20000;

// Check if reset was clicked
if (isset($_POST['reset'])) {
    $state = '';
    $district = '';
    $type = '';
    $gender = '';
    $min_price = 4000;
    $max_price = 20000;
}

// Build the SQL query with filters
$sql = "SELECT * FROM `addowner` 
        INNER JOIN `addroom` ON addowner.pid=addroom.pid 
        INNER JOIN `photo` ON addroom.pid=photo.pid 
        WHERE 1=1";

// Add conditions based on filters
if (!empty($state)) {
    $sql .= " AND addroom.state = '" . mysqli_real_escape_string($con, $state) . "'";
}
if (!empty($district)) {
    $sql .= " AND addroom.district = '" . mysqli_real_escape_string($con, $district) . "'";
}
if (!empty($type)) {
    $sql .= " AND addowner.ptype = '" . mysqli_real_escape_string($con, $type) . "'";
}
if (!empty($gender)) {
    $sql .= " AND addroom.gender = '" . mysqli_real_escape_string($con, $gender) . "'";
}
$sql .= " AND addroom.mamount BETWEEN $min_price AND $max_price";

// Execute the query
$search_result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Accommodation - Find Your Space</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.css" rel="stylesheet">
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

    /* Fixed Profile Icon Styles */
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

    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/paper.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
    }

    .main-container {
        display: flex;
        width: 100%;
        max-width: 1400px;
        margin: 20px auto;
        gap: 20px;
        padding: 0 15px;
    }

    /* 3:9 Ratio Layout */
    .filter-column {
        width: 25%; /* 3 parts of 12 */
        min-width: 300px;
        padding: 20px;
        position: sticky;
        top: 120px;
        height: calc(100vh - 140px);
        overflow-y: auto;
        background-color: white;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        z-index: 100;
    }

    .content-column {
        width: 75%; /* 9 parts of 12 */
        flex-grow: 1;
    }

    /* Optimized Filter Section */
    .filter-section {
        padding: 20px;
    }

    .filter-section h3 {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: var(--primary-color);
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 8px;
        color: var(--dark-color);
    }

    .form-select, .form-control {
        padding: 10px 12px;
        font-size: 0.95rem;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    /* Compact Property Cards */
    .property-row {
        display: flex;
        align-items: center;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        padding: 20px;
        transition: all 0.2s ease;
    }

    .property-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .property-image {
        width: 200px;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 20px;
        flex-shrink: 0;
    }

    .property-details {
        flex-grow: 1;
        min-width: 0;
    }

    .property-details h4 {
        font-size: 1.2rem;
        margin-bottom: 8px;
    }

    .property-details p {
        font-size: 0.9rem;
        margin-bottom: 8px;
        color: #666;
    }

    .property-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--secondary-color);
        min-width: 150px;
        text-align: right;
        margin: 0 15px;
    }

    /* Footer Styles */
    .footer {
        background-color: #2c3e50;
        color: #fff;
        padding: 60px 0 30px;
        position: relative;
        overflow: hidden;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #3498db, #e74c3c);
    }

    .footer h5 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .footer h5::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 2px;
        background: #3498db;
    }

    .footer p {
        color: #bdc3c7;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .footer ul {
        list-style: none;
        padding: 0;
    }

    .footer ul li {
        margin-bottom: 12px;
    }

    .footer ul li a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
        font-size: 0.95rem;
    }

    .footer ul li a:hover {
        color: #3498db;
        transform: translateX(5px);
    }

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: #fff;
        margin-right: 10px;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background-color: #3498db;
        transform: translateY(-3px);
        color: #fff;
    }

    .footer hr {
        border-color: rgba(255, 255, 255, 0.1);
        margin: 30px 0;
    }

    .footer .text-center p {
        margin-bottom: 0;
        font-size: 0.9rem;
        color: #7f8c8d;
    }

    /* App Download Buttons */
    .footer .img-fluid {
        max-width: 150px;
        transition: transform 0.3s ease;
        margin-bottom: 10px;
    }

    .footer .img-fluid:hover {
        transform: scale(1.05);
    }

    /* Compact Price Slider */
    .noUi-target {
        margin-bottom: 20px;
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .main-container {
            flex-direction: column;
        }
        .filter-column {
            width: 100%;
            position: static;
            height: auto;
            margin-bottom: 20px;
        }
        .content-column {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .property-row {
            flex-direction: column;
            text-align: center;
        }
        .property-image {
            width: 100%;
            height: 200px;
            margin-right: 0;
            margin-bottom: 15px;
        }
        .property-price {
            text-align: center;
            margin: 15px 0;
        }
        .filter-column {
            padding: 15px;
        }
        
        /* Responsive adjustments for footer */
        .footer {
            text-align: center;
            padding: 40px 0 20px;
        }
        
        .footer h5::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .footer ul li a:hover {
            transform: none;
        }
        
        .social-icon {
            margin: 0 5px 10px;
        }
        
        .footer .col-md-6 {
            margin-bottom: 30px;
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Find Your Perfect Accommodation</h1>
            <p class="lead mb-4">Browse through our wide selection of PGs and rental properties</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container-fluid px-0">
        <div class="main-container">
            <!-- Filter Column (3/12) -->
            <div class="filter-column">
                <form method="post" action="view.php" id="filterForm">
                    <div class="filter-section">
                        <h3 class="mb-3"><i class="fas fa-filter me-2"></i>Filters</h3>
                        
                        <div class="mb-3">
                            <label for="state" class="form-label">State</label>
                            <select name="state" id="state" class="form-select">
                                <option value="">Select State</option>
                                <?php
                                $states = mysqli_query($con, "SELECT DISTINCT state FROM `addroom`");
                                while ($row = mysqli_fetch_assoc($states)) {
                                    $selected = ($state == $row['state']) ? 'selected' : '';
                                    echo "<option value=\"{$row['state']}\" $selected>{$row['state']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="district" class="form-label">District</label>
                            <select name="district" id="district" class="form-select">
                                <option value="">Select District</option>
                                <?php
                                $districts = mysqli_query($con, "SELECT DISTINCT district FROM `addroom`");
                                while ($row = mysqli_fetch_assoc($districts)) {
                                    $selected = ($district == $row['district']) ? 'selected' : '';
                                    echo "<option value=\"{$row['district']}\" $selected>{$row['district']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">Select type</option>
                                <?php
                                $types = mysqli_query($con, "SELECT DISTINCT ptype FROM `addowner`");
                                while ($row = mysqli_fetch_assoc($types)) {
                                    $selected = ($type == $row['ptype']) ? 'selected' : '';
                                    echo "<option value=\"{$row['ptype']}\" $selected>{$row['ptype']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <?php
                                $genders = mysqli_query($con, "SELECT DISTINCT gender FROM `addroom`");
                                while ($row = mysqli_fetch_assoc($genders)) {
                                    $selected = ($gender == $row['gender']) ? 'selected' : '';
                                    echo "<option value=\"{$row['gender']}\" $selected>{$row['gender']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Price Range (₹)</label>
                            <div id="rangeSlider" class="mb-2"></div>
                            <div class="row g-2">
                                <div class="col-5">
                                    <input type="text" id="minValue" name="min_price" class="form-control" value="<?php echo $min_price; ?>">
                                </div>
                                <div class="col-2 text-center pt-2">
                                    to
                                </div>
                                <div class="col-5">
                                    <input type="text" id="maxValue" name="max_price" class="form-control" value="<?php echo $max_price; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-1"></i> Apply
                            </button>
                            <button type="submit" name="reset" value="1" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Content Column (9/12) -->
            <div class="content-column">
                <div class="property-list">
                    <?php if (mysqli_num_rows($search_result) > 0): ?>
                        <?php while ($row = mysqli_fetch_array($search_result)): ?>
                        <div class="property-row">
                            <img src="upload/<?php echo $row['photo1']; ?>" alt="Property" class="property-image">
                            <div class="property-details">
                                <h4><?php echo $row['pname']; ?></h4>
                                <p class="text-muted mb-1">
                                    <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                    <?php echo $row['faddress']; ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-star text-warning me-1"></i>
                                    <?php echo $row['amenities']; ?>
                                </p>
                                <div class="d-flex">
                                    <span class="badge bg-primary me-2"><?php echo $row['gender']; ?></span>
                                    <span class="badge bg-secondary"><?php echo $row['ptype']; ?></span>
                                </div>
                            </div>
                            <div class="property-price">
                                ₹<?php echo $row['mamount']; ?>/mo
                            </div>
                            <form action="pview.php" method="POST">
                                <input type="hidden" name="pid" value="<?php echo htmlspecialchars($row['pid']); ?>">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Details</button>
                            </form>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h4>No properties found</h4>
                            <p class="mb-0">Adjust your filters to see more results</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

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
    <script src="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.js"></script>
    <script>
        // Initialize range slider
        var rangeSlider = document.getElementById('rangeSlider');
        var minValueInput = document.getElementById('minValue');
        var maxValueInput = document.getElementById('maxValue');

        noUiSlider.create(rangeSlider, {
            start: [<?php echo $min_price; ?>, <?php echo $max_price; ?>],
            connect: true,
            step: 500,
            range: {
                'min': 4000,
                'max': 20000
            },
            format: {
                to: function (value) {
                    return Math.round(value);
                },
                from: function (value) {
                    return Number(value);
                }
            }
        });

        rangeSlider.noUiSlider.on('update', function (values, handle) {
            if (handle === 0) {
                minValueInput.value = values[0];
            } else {
                maxValueInput.value = values[1];
            }
        });

        // Update slider when input values change
        minValueInput.addEventListener('change', function() {
            rangeSlider.noUiSlider.set([this.value, null]);
        });

        maxValueInput.addEventListener('change', function() {
            rangeSlider.noUiSlider.set([null, this.value]);
        });

        // Reset form functionality
        document.querySelector('[name="reset"]').addEventListener('click', function() {
            document.querySelectorAll('select').forEach(select => {
                select.selectedIndex = 0;
            });
            rangeSlider.noUiSlider.set([4000, 20000]);
            document.getElementById('filterForm').submit();
        });
    </script>
</body>
</html>