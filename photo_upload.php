<?php
session_start();
$pid = $_SESSION['pid'];
?>
<?php 
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
$result=''; 
$host="localhost";
$user="root";
$password="";
$database="findyourspace";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try{
    $con=mysqli_connect($host, $user, $password, $database);
}catch (Exception $ex){
    echo'Error';
}
if(isset($_POST['insert']))
{
    extract($_POST);
    $photo1 = generateRandomString().".".pathinfo($_FILES['photo1']['name'], PATHINFO_EXTENSION);
    $photo2 = generateRandomString().".".pathinfo($_FILES['photo2']['name'], PATHINFO_EXTENSION);
    $photo3 = generateRandomString().".".pathinfo($_FILES['photo3']['name'], PATHINFO_EXTENSION);
    $photo4 = generateRandomString().".".pathinfo($_FILES['photo4']['name'], PATHINFO_EXTENSION);
    $photo5 = generateRandomString().".".pathinfo($_FILES['photo5']['name'], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['photo1']['tmp_name'], "upload/".$photo1);
    move_uploaded_file($_FILES['photo2']['tmp_name'], "upload/".$photo2);
    move_uploaded_file($_FILES['photo3']['tmp_name'], "upload/".$photo3);
    move_uploaded_file($_FILES['photo4']['tmp_name'], "upload/".$photo4);
    move_uploaded_file($_FILES['photo5']['tmp_name'], "upload/".$photo5);
    
    $sql = "INSERT INTO `photo`(`pid`, `photo1`, `photo2`, `photo3`, `photo4`, `photo5`) VALUES  ('$pid','$photo1','$photo2','$photo3','$photo4','$photo5')";
    $res = $con->query($sql);
    header('Location: index.php');
    if($res){
        $result='<div class="alert alert-success">Registered Sucessfully</div>'; 
    }else{
        echo "Data not Inserted";;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photos - Find Your Space</title>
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

    .container {
        max-width: 100%;
        padding: 0 15px;
    }

    @media (min-width: 1200px) {
        .container {
            max-width: 1140px;
        }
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
        padding: 30px 0;
        background-color: #ffffff;
    }

    .outer-box {
        display: flex;
        width: 100%;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    /* Left Side - Light Grey - 25% width */
    .outer-background {
        flex: 0 0 25%;
        max-width: 25%;
        background: var(--sidebar-bg);
        padding: 40px 25px 25px;
        color: var(--primary-color);
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .outer-background h1 {
        font-size: 1.4rem;
        margin-bottom: 25px;
        position: relative;
        z-index: 2;
        color: var(--primary-color);
    }

    /* Enhanced Progress Steps */
    .progress-container {
        width: 100%;
        margin: 0 0 25px 0;
        position: relative;
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .progress-step {
        width: 36px;
        height: 36px;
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
        font-size: 0.9rem;
    }

    .progress-step::after {
        content: attr(data-title);
        position: absolute;
        top: 45px;
        left: 50%;
        transform: translateX(-50%);
        width: 90px;
        text-align: center;
        color: #666;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .progress-step.active::after {
        color: var(--primary-color);
        font-weight: bold;
    }

    .progress-bar {
        position: absolute;
        top: 18px;
        left: 0;
        height: 4px;
        background: #e0e0e0;
        width: 100%;
        z-index: 1;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--progress-complete), var(--progress-active));
        width: 100%;
        transition: width 0.4s ease;
    }

    .step-content {
        margin-top: 20px;
        padding: 0 5px;
        text-align: center;
    }

    .step-content h3 {
        color: var(--primary-color);
        margin-bottom: 12px;
        font-size: 1rem;
    }

    .step-content p {
        color: #666;
        font-size: 0.8rem;
        line-height: 1.4;
    }

    /* Person Image */
    .person-img {
        text-align: center;
        margin-top: 30px;
        position: relative;
        z-index: 2;
    }

    .person-img img {
        max-width: 90%;
        height: auto;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }

    /* Right Side Form - 75% width */
    .registration-side {
        flex: 0 0 75%;
        max-width: 75%;
        padding: 40px 25px 25px;
        background-color: white;
    }

    .registration-side h1 {
        color: var(--primary-color);
        font-size: 1.6rem;
        margin-bottom: 15px;
    }

    .registration-side h6 {
        color: var(--dark-color);
        margin-bottom: 20px;
        font-size: 1rem;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-control {
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #ddd;
        transition: all 0.3s;
        width: 100%;
        font-size: 0.9rem;
    }

    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }

    .label_text {
        display: block;
        margin-bottom: 8px;
        color: var(--dark-color);
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* Upload Containers */
    .upload-container {
        margin-bottom: 20px;
    }

    .upload-container label {
        display: block;
        margin-bottom: 8px;
        color: var(--dark-color);
        font-weight: 500;
        font-size: 0.9rem;
    }

    .preview {
        width: 200px;
        height: 150px;
        border: 2px dashed #ddd;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 10px;
        background-color: #f8f9fa;
    }

    .preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .error-message {
        font-size: 0.8rem;
        color: var(--accent-color);
        margin-top: 5px;
    }

    /* Button */
    .btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        transition: all 0.3s;
        border: none;
        background-color: var(--secondary-color);
        color: white;
        font-size: 0.9rem;
        margin-top: 20px;
    }

    .btn:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
    }

    /* Footer */
    .credit-section {
        background-color: var(--dark-color);
        color: white;
        padding: 30px 15px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .colm {
        width: 180px;
        margin-bottom: 20px;
    }

    .colm h1, .colm h2 {
        color: white;
        font-size: 1.1rem;
        margin-bottom: 15px;
    }

    .colm a {
        display: block;
        color: #bdc3c7;
        text-decoration: none;
        margin-bottom: 8px;
        transition: all 0.3s;
        font-size: 0.85rem;
    }

    .colm a:hover {
        color: white;
    }

    .social-credits {
        display: flex;
        gap: 12px;
    }

    .social-credits a {
        color: white;
        font-size: 1.1rem;
    }

    .logoc {
        height: 28px;
        margin-right: 8px;
    }

    /* Responsive Design - Mobile View */
    @media (max-width: 992px) {
        .outer-box {
            flex-direction: column;
        }
        
        .outer-background, .registration-side {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 20px;
        }
        
        .person-img {
            margin-top: 20px;
        }

        .preview {
            width: 180px;
            height: 135px;
        }
    }

    @media (max-width: 768px) {
        .outer-background h1 {
            font-size: 1.2rem;
        }
        
        .progress-step {
            width: 32px;
            height: 32px;
        }
        
        .progress-step::after {
            font-size: 0.65rem;
            width: 70px;
            top: 40px;
        }

        .step-content h3 {
            font-size: 0.9rem;
        }

        .step-content p {
            font-size: 0.75rem;
        }
        
        .registration-side h1 {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 576px) {
        .outer-background, .registration-side {
            padding: 15px;
        }
        
        .outer-background h1 {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .registration-side h1 {
            font-size: 1.3rem;
        }

        .progress-step {
            width: 28px;
            height: 28px;
        }

        .progress-step i {
            font-size: 0.8rem;
        }

        .progress-step::after {
            font-size: 0.6rem;
            width: 60px;
            top: 35px;
        }

        .preview {
            width: 150px;
            height: 112px;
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
        <div class="container">
            <div class="outer-box">
                <div class="outer-background">
                    <h1>Upload Your Property in Three Easy Steps</h1>
                    
                    <!-- Enhanced Progress Steps -->
                    <div class="progress-container">
                        <div class="progress-bar">
                            <div class="progress-bar-fill"></div>
                        </div>
                        <div class="progress-steps">
                            <div class="progress-step completed" data-title="Basic Information">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="progress-step completed" data-title="Property Details">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="progress-step active" data-title="Add Photos">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-content">
                        <h3>Step 3: Add Photos</h3>
                        <p>Upload high-quality photos of your property to attract potential tenants. Include images of all important areas.</p>
                    </div>

                    <div class="person-img">
                        <img src="images/room_details2 (2).png" alt="Property Photos">
                    </div>
                </div>

                <div class="registration-side">
                    <form action="" class="room_address" enctype="multipart/form-data" id="uploadForm" method="POST">
                        <div class="form-group">
                            <label class="label_text"><b>Room ID</b></label>
                            <input type="text" class="form-control" readonly name="pid" id="pid" value="<?php echo $pid; ?>">
                        </div>
                        
                        <h1>Property Photos</h1>
                        <h6 style="margin-bottom: 20px;">(The images you add will be shown in the Room Profile)</h6>
                        
                        <div class="upload-container">
                            <label class="label_text" for="photo1">Cover Photo (Required)</label>
                            <input type="file" class="form-control" id="photo1" name="photo1" accept=".jpg, .jpeg, .png" required>
                            <div class="preview" id="preview1">Cover Photo Preview</div>
                            <div class="error-message" id="errorMessage1"></div>
                        </div>
                        
                        <div class="upload-container">
                            <label class="label_text" for="photo2">Photo 2 (Required)</label>
                            <input type="file" class="form-control" id="photo2" name="photo2" accept=".jpg, .jpeg, .png" required>
                            <div class="preview" id="preview2">Photo Preview</div>
                            <div class="error-message" id="errorMessage2"></div>
                        </div>
                        
                        <div class="upload-container">
                            <label class="label_text" for="photo3">Photo 3 (Required)</label>
                            <input type="file" class="form-control" id="photo3" name="photo3" accept=".jpg, .jpeg, .png" required>
                            <div class="preview" id="preview3">Photo Preview</div>
                            <div class="error-message" id="errorMessage3"></div>
                        </div>
                        
                        <div class="upload-container">
                            <label class="label_text" for="photo4">Photo 4 (Required)</label>
                            <input type="file" class="form-control" id="photo4" name="photo4" accept=".jpg, .jpeg, .png" required>
                            <div class="preview" id="preview4">Photo Preview</div>
                            <div class="error-message" id="errorMessage4"></div>
                        </div>
                        
                        <div class="upload-container">
                            <label class="label_text" for="photo5">Photo 5 (Optional)</label>
                            <input type="file" class="form-control" id="photo5" name="photo5" accept=".jpg, .jpeg, .png">
                            <div class="preview" id="preview5">Photo Preview</div>
                            <div class="error-message" id="errorMessage5"></div>
                        </div>

                        <div class="btn_end">
                            <button class="btn" id="uploadButton" name="insert" type="submit">Upload Photos</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <div class="credit-section">
        <div class="container">
            <div class="colm colm1">
                <h1><img class="logoc" src="images/Logo2.png" alt="Logo"> Find Your Space.</h1>
                <h2>Follow</h2>
                <div class="social-credits">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
            <div class="colm">
                <h2>COMPANY</h2>
                <a href="#">Careers</a>
                <a href="#">About Us</a>
                <a href="#">For Partners</a>
                <a href="#">Terms</a>
                <a href="#">Annual Return</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Contact Us</a>
                <a href="#">Unsubscribe</a>
                <a href="#">Merger Hearing Advertisement</a>
            </div>
            <div class="colm">
                <h2>PARTNER SITES</h2>
                <a href="#">marksentry.com</a>
                <a href="#">brconstruction.org</a>
                <a href="#">findadonner.org</a>
                <a href="#">rentcar.com</a>
                <a href="#">onlineexamination.org</a>
                <a href="#">localarticianmarketplace.com</a>
            </div>
            <div class="colm">
                <h2>EXPLORE</h2>
                <a href="#">News</a>
                <a href="#">Home Loans</a>
                <a href="#">Sitemap</a>
                <a href="#">International</a>
            </div>
            <div class="colm colm5">
                <h2>EXPERIENCE HOUSING APP ON MOBILE</h2>
                <a href="#"><img src="images/applestore.png" alt="Apple"></a>
                <a href="#"><img src="images/googleplay.webp" alt="Google"></a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
    <script>
        function handleFileSelect(event) {
            const file = event.target.files[0];
            const inputId = event.target.id;
            const previewId = 'preview' + inputId.replace('photo', '');
            const errorId = 'errorMessage' + inputId.replace('photo', '');
            const previewContainer = document.getElementById(previewId);
            const errorContainer = document.getElementById(errorId);

            // Clear previous error message and preview
            errorContainer.textContent = '';
            previewContainer.innerHTML = '';

            if (file) {
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                const maxSize = 5 * 1024 * 1024; // 5MB

                if (!validTypes.includes(file.type)) {
                    errorContainer.textContent = 'Please upload a JPEG or PNG image.';
                    return;
                }

                if (file.size > maxSize) {
                    errorContainer.textContent = 'File size must be less than 5MB.';
                    return;
                }

                const fileReader = new FileReader();
                fileReader.onload = function(e) {
                    const preview = document.createElement('img');
                    preview.src = e.target.result;
                    previewContainer.appendChild(preview);
                };
                fileReader.readAsDataURL(file);
            }
        }

        // Add event listeners to all file inputs
        document.getElementById('photo1').addEventListener('change', handleFileSelect);
        document.getElementById('photo2').addEventListener('change', handleFileSelect);
        document.getElementById('photo3').addEventListener('change', handleFileSelect);
        document.getElementById('photo4').addEventListener('change', handleFileSelect);
        document.getElementById('photo5').addEventListener('change', handleFileSelect);
    </script>
</body>
</html>