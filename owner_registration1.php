<?php 
$n = 3;
function getRandomString($n)
{
  $characters = '0123456789';
  $randomString = 'Property/';

  for ($i = 0; $i < $n; $i++) {
    $index = rand(0, strlen($characters) - 1);
    $randomString .= $characters[$index];
  }

  return $randomString;
}
?>
<?php  
$result='';
session_start();
  if(isset($_POST['insert'])){
    
    extract($_POST);
    if($password!=$cpassword) {
$result='<div class="alert alert-danger">Password Mismatch</div>';
    }else{    
    $mysqli = new mysqli("localhost",'root','','findyourspace');
    $sql = "INSERT INTO `addowner`(`pid`, `ptype`, `fname`, `phone`, `email`, `password`) VALUES ('$pid','$ptype','$fname','$phone','$email','$password')";
    $res = $mysqli->query($sql);
    header('Location: room_registration.php');
            $_SESSION['pid'] = $pid;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Registration - Find Your Space</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
        --progress-active: #3498db;
        --progress-complete: #b3d7ff;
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

    /* Registration Section */
    .registration-section {
        padding: 40px 0;
        background-color: #ffffff;
    }

    .outer-box {
        display: flex;
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    /* Left Side - Light Grey */
    .outer-background {
        flex: 1;
        background: var(--sidebar-bg);
        padding: 40px;
        color: var(--primary-color);
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .outer-background h1 {
        font-size: 2rem;
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
        color: var(--primary-color);
    }

    /* Enhanced Progress Steps */
    .progress-container {
        width: 100%;
        margin: 40px 0;
        position: relative;
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .progress-step {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-weight: bold;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        border: 3px solid white;
    }

    .progress-step.active {
        background: var(--progress-active);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 15px rgba(52, 152, 219, 0.3);
    }

    .progress-step.completed {
        background: var(--progress-complete);
        color: var(--primary-color);
        border-color: var(--progress-active);
    }

    .progress-step i {
        font-size: 1.2rem;
    }

    .progress-step::after {
        content: attr(data-title);
        position: absolute;
        top: 60px;
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
        text-align: center;
        color: #666;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .progress-step.active::after {
        color: var(--primary-color);
        font-weight: bold;
    }

    .progress-bar {
        position: absolute;
        top: 25px;
        left: 0;
        height: 4px;
        background: #e0e0e0;
        width: 100%;
        z-index: 1;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--progress-complete), var(--progress-active));
        width: 0%;
        transition: width 0.4s ease;
    }

    .step-content {
        margin-top: 80px;
        padding: 0 20px;
        text-align: center;
    }

    .step-content h3 {
        color: var(--primary-color);
        margin-bottom: 15px;
        font-size: 1.3rem;
    }

    .step-content p {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    /* Person Image */
    .person-img {
        text-align: center;
        margin-top: 40px;
        position: relative;
        z-index: 2;
    }

    .person-img img {
        max-width: 100%;
        height: auto;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }

    /* Right Side Form */
    .registration-side {
        flex: 1;
        padding: 40px;
        background-color: white;
    }

    .registration-side h3 {
        color: var(--primary-color);
        font-size: 1.5rem;
        margin-bottom: 5px;
    }

    .registration-side h2 {
        color: var(--dark-color);
        font-size: 1.8rem;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }

    .label_text {
        display: block;
        margin-bottom: 10px;
        color: var(--dark-color);
        font-weight: 500;
    }

    .form-check {
        margin-bottom: 10px;
    }

    .form-check-input {
        width: 20px;
        height: 20px;
        margin-right: 10px;
    }

    .form-check-label {
        color: var(--dark-color);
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

    .last {
        margin-top: 20px;
        text-align: center;
    }

    .last a {
        color: var(--secondary-color);
        text-decoration: none;
        font-weight: 500;
    }

    .last a:hover {
        text-decoration: underline;
    }

    /* Footer */
    .footer {
        background-color: var(--dark-color);
        color: white;
        padding: 50px 0 20px;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        padding: 0 20px;
    }

    .footer-logo {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .footer h2 {
        font-size: 1.2rem;
        margin-bottom: 20px;
        color: white;
    }

    .footer ul {
        list-style: none;
        padding: 0;
    }

    .footer li {
        margin-bottom: 10px;
    }

    .footer a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s;
    }

    .footer a:hover {
        color: white;
    }

    .social-icon {
        color: white;
        font-size: 1.5rem;
        margin-right: 15px;
    }

    .text-center {
        text-align: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .outer-box {
            flex-direction: column;
        }
        
        .outer-background, .registration-side {
            padding: 30px;
        }
        
        .person-img {
            margin-top: 30px;
        }
    }

    @media (max-width: 576px) {
        .outer-background, .registration-side {
            padding: 20px;
        }
        
        .outer-background h1 {
            font-size: 1.5rem;
        }
        
        .registration-side h2 {
            font-size: 1.5rem;
        }
        
        .progress-step {
            width: 40px;
            height: 40px;
        }
        
        .progress-step::after {
            font-size: 0.8rem;
            width: 90px;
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
            </div>
        </div>
    </nav>

    <!-- Registration Section -->
    <section class="registration-section">
        <div class="outer-box">
            <div class="outer-background">
                <h1>Upload Your Property in Three Easy Steps</h1>
                
                <!-- Enhanced Progress Steps -->
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width: 33%"></div>
                    </div>
                    <div class="progress-steps">
                        <div class="progress-step active" data-title="Basic Information">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="progress-step" data-title="Property Details">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="progress-step" data-title="Add Photos">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                </div>
                
                <div class="step-content">
                    <h3>Step 1: Basic Information</h3>
                    <p>Start by providing your basic details and property type. This helps us customize the experience for you.</p>
                </div>

                <div class="person-img">
                    <img src="images/listing_property.png" alt="Property Registration">
                </div>
            </div>

            <div class="registration-side">
                <?php echo $result; ?>
                <h3>Welcome</h3>
                <h2>New to Find Your Space? <br>Let's get you started</h2>
                
                <form action="" id="uploadForm" method="POST" class="registration-form">
                    <div class="check">
                        <div class="form-group">
                            <label class="label_text">Property Type: <br>(Select one option)</label>
                            <div class="form-check">
                                <input type="hidden" name="pid" id="pid" value="<?php echo getRandomString($n); ?>">
                                <input class="form-check-input" type="radio" id="ptype" name="ptype" value="Rent" required>
                                <label class="form-check-label" for="rentOption">Rent</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="ptype" name="ptype" value="PGs/Co-Living">
                                <label class="form-check-label" for="pgOption">PG/Co-living</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="ptype" name="ptype" value="Hostel">
                                <label class="form-check-label" for="hostelOption">Hostel</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="fname" id="fname" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" id="email" placeholder="email@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" name="cpassword" id="cassword" placeholder="Re-type password" required>
                    </div>
                    <div class="btn_end">
                        <button class="btn btn-primary" name="insert" type="submit" id="uploadBtn">Register</button>
                    </div>
                    <div class="last">
                        <p id="registerLink">
                            Already registered? <a href="owner_login.php">Click here to login</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </section>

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
                        <a href="#" class="mb-2"><img src="images/googleplay.webp" alt="Google Play" class="img-fluid"></a>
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
</body>
</html>