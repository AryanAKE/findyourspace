<?php
session_start();
$pid = $_SESSION['pid'];
?>
<?php
if (isset($_POST['insert'])) {
    extract($_POST);

    $selected_amenities = implode(',', $amenities);

    $mysqli = new mysqli("localhost", 'root', '', 'findyourspace');
    $sql = "INSERT INTO `addroom`(`pid`, `state`, `district`, `city`, `pin_code`, `landmark`, `faddress`, `pname`, `gender`, `htype`, `troom`, `aroom`, `oroom`, `ftype`, `amenities`, `mamount`, `samount`, `abills`) VALUES ('$pid','$state','$district','$city','$pin_code','$landmark','$faddress','$pname','$gender','$htype','$troom','$aroom','$oroom','$ftype','$selected_amenities','$mamount','$samount','$abills')";
    $res = $mysqli->query($sql);
    header('Location: photo_upload.php');

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Registration - Find Your Space</title>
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
    padding: 25px;
    color: var(--primary-color);
    display: flex;
    flex-direction: column;
    position: relative;
    padding-top: 40px; /* Added padding at the top */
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
    margin: 30px 0; /* Adjusted margin */
    position: relative;
    order: 2; /* Move progress below image */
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
        width: 66%;
        transition: width 0.4s ease;
    }

    .step-content {
    margin-top: 20px;
    padding: 0 5px;
    text-align: center;
    order: 3; /* Move content to bottom */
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
    margin-top: 30px; /* Reduced space above image */
    margin-bottom: 20px; /* Added space below image */
    position: relative;
    z-index: 2;
    order: 1; /* Move image to top */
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
        padding: 25px;
        background-color: white;
    }

    .registration-side h1 {
        color: var(--primary-color);
        font-size: 1.6rem;
        margin-bottom: 15px;
    }

    .registration-side h4 {
        color: var(--dark-color);
        margin-top: 15px;
        margin-bottom: 12px;
        font-size: 1.1rem;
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

    .input-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .input-row .add_detials {
        flex: 1;
    }

    textarea {
        min-height: 90px;
        resize: vertical;
        font-size: 0.9rem;
    }

    /* Radio Button Groups */
    .add_gender, .house_type, .add_furnish {
        display: flex;
        gap: 12px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .gender, .housetype, .furnish {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .gender:hover, .housetype:hover, .furnish:hover {
        border-color: var(--secondary-color);
    }

    .gender img, .housetype img {
        width: 35px;
        height: 35px;
        margin-right: 8px;
    }

    .gender h3, .housetype h3 {
        margin: 0;
        font-size: 0.9rem;
    }

    .radio_max {
        display: none;
    }

    .radio_max:checked + label {
        border-color: var(--secondary-color);
        background-color: rgba(52, 152, 219, 0.1);
    }

    /* Amenities Select */
    .add_amenities {
        margin-bottom: 15px;
    }

    /* Pricing Section */
    .add_pricing {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .room_price {
        position: relative;
        flex: 1;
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

    /* Button */
    .btn_end {
        text-align: center;
        margin-top: 25px;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        transition: all 0.3s;
        border: none;
        background-color: var(--secondary-color);
        color: white;
        font-size: 0.9rem;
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

        .input-row, .add_pricing {
            flex-direction: column;
            gap: 12px;
        }
        
        .progress-step::after {
            font-size: 0.7rem;
            width: 80px;
        }

        .registration-side h1 {
            font-size: 1.4rem;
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

        .step-content {
            margin-top: 20px;
        }
        
        .person-img img {
            max-width: 80%;
        }

        .house_type {
            gap: 8px;
        }

        .housetype img {
            width: 30px;
            height: 30px;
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

        .step-content h3 {
            font-size: 0.9rem;
        }

        .step-content p {
            font-size: 0.75rem;
        }

        .gender, .housetype, .furnish {
            padding: 6px 10px;
        }

        .gender h3, .housetype h3 {
            font-size: 0.85rem;
        }

        .credit-section {
            padding: 20px 10px;
        }

        .colm {
            width: 150px;
            margin-bottom: 15px;
        }

        .colm h1, .colm h2 {
            font-size: 1rem;
            margin-bottom: 12px;
        }

        .colm a {
            font-size: 0.8rem;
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
                            <div class="progress-step active" data-title="Property Details">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="progress-step" data-title="Add Photos">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-content">
                        <h3>Step 2: Property Details</h3>
                        <p>Provide detailed information about your property including location, amenities, and pricing to attract potential tenants.</p>
                    </div>

                    <div class="person-img">
                        <img src="images/room_details2 (2).png" alt="Property Details">
                    </div>
                </div>

                <div class="registration-side">
                    <form action="" class="room_address" method="POST">
                        <div class="form-group">
                            <label class="label_text"><b>Room ID</b></label>
                            <input type="text" class="form-control" readonly name="pid" id="pid" value="<?php echo $pid; ?>">
                        </div>
                        
                        <h1>Rental / PG / Hostel Full Address</h1>
                        <div class="input-row">
                            <div class="add_detials">
                                <label class="label_text" for="state">Enter State</label>
                                <input type="text" class="form-control" name="state" id="state" placeholder="example: Assam" required>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="district">Enter District</label>
                                <input type="text" class="form-control" name="district" id="district" placeholder="example: Dibrugarh" required>
                            </div>
                        </div>
                        <div class="input-row">
                            <div class="add_detials">
                                <label class="label_text" for="city">Enter City/Town</label>
                                <input type="text" class="form-control" name="city" id="city" placeholder="example: dibrugarh" required>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="pin_code">Pin Code</label>
                                <input type="number" class="form-control" name="pin_code" id="pin_code" placeholder="example: 786001" required>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="landmark">Landmark(college nearby)</label>
                                <input type="text" class="form-control" name="landmark" id="landmark" placeholder="example: DHSK college" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label_text" for="full_address">Enter Full Address</label>
                            <textarea class="form-control" name="faddress" id="faddress" placeholder="Full Address" required></textarea>
                        </div>
                        
                        <h1>Rental / PG / Hostel Full Detail</h1>
                        <div class="form-group">
                            <label class="label_text" for="p_name">Enter Rental / PG / Hostel Name</label>
                            <input type="text" class="form-control" name="pname" id="pname" placeholder="Full Name" required>
                        </div>

                        <h4>Gender</h4>
                        <div class="add_gender">
                            <input type="radio" class="radio_max" id="gender_male" name="gender" value="Male" required>
                            <label for="gender_male" class="gender">
                                <h3>Male</h3>
                            </label>
                            
                            <input type="radio" class="radio_max" id="gender_female" name="gender" value="Female" required>
                            <label for="gender_female" class="gender">
                                <h3>Female</h3>
                            </label>
                            
                            <input type="radio" class="radio_max" id="gender_coliving" name="gender" value="Co-living" required>
                            <label for="gender_coliving" class="gender">
                                <h3><i class="fa-solid fa-rainbow"></i> Co-living</h3>
                            </label>
                        </div>
                        
                        <h4>House Type</h4>
                        <div class="house_type">
                            <input type="radio" class="radio_max" id="htype_apartment" name="htype" value="Apartment" required>
                            <label for="htype_apartment" class="housetype">
                                <img src="images/apartment.png" alt="Apartment">
                                <h3>Apartment</h3>
                            </label>

                            <input type="radio" class="radio_max" id="htype_independent_floor" name="htype" value="Independent Floor" required>
                            <label for="htype_independent_floor" class="housetype">
                                <img src="images/Independent floor.png" alt="Independent Floor">
                                <h3>Independent Floor</h3>
                            </label>

                            <input type="radio" class="radio_max" id="htype_independent_house" name="htype" value="Independent House" required>
                            <label for="htype_independent_house" class="housetype">
                                <img src="images/Independent house.png" alt="Independent House">
                                <h3>Independent House</h3>
                            </label>

                            <input type="radio" class="radio_max" id="htype_attached_room" name="htype" value="Attached Room" required>
                            <label for="htype_attached_room" class="housetype">
                                <img src="images/attached room.png" alt="Attached Room">
                                <h3>Attached Room</h3>
                            </label>
                        </div>
                        
                        <h4>Occupancy</h4>
                        <div class="input-row">
                            <div class="add_detials">
                                <label class="label_text" for="total_rooms">Total Rooms</label>
                                <input type="number" class="form-control" name="troom" id="troom" required>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="available_rooms">Rooms Available</label>
                                <input type="number" class="form-control" name="aroom" id="aroom" required>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="occ_per_room">Occupancy per-Room</label>
                                <input type="number" class="form-control" name="oroom" id="oroom" required>
                            </div>
                        </div>

                        <h4>Furnish type</h4>
                        <div class="add_furnish">
                            <input type="radio" class="radio_max" id="ftype_fully" name="ftype" value="Fully Furnished" required>
                            <label for="ftype_fully" class="furnish">
                                <i class="fa-solid fa-couch"></i> Fully Furnished
                            </label>
                            
                            <input type="radio" class="radio_max" id="ftype_semi" name="ftype" value="Semi Furnished" required>
                            <label for="ftype_semi" class="furnish">
                                <i class="fa-solid fa-couch"></i> Semi Furnished
                            </label>
                            
                            <input type="radio" class="radio_max" id="ftype_unfurnished" name="ftype" value="Unfurnished" required>
                            <label for="ftype_unfurnished" class="furnish">
                                <i class="fa-solid fa-couch"></i> Unfurnished
                            </label>
                        </div>

                        <h4>Add Furnishings / Amenities</h4>
                        <div class="form-group">
                            <select name="amenities[]" id="amenities" multiple required>
                                <option value="Geyser">Geyser</option>
                                <option value="Bed">Bed</option>
                                <option value="Water Purifier">Water Purifier</option>
                                <option value="Cupboard">Cupboard</option>
                                <option value="Dining Table">Dining Table</option>
                                <option value="AC">AC</option>
                                <option value="Fridge">Fridge</option>
                                <option value="Gas Pipeline">Gas Pipeline</option>
                                <option value="Power Backup">Power Backup</option>
                                <option value="Pet Allowed">Pet Allowed</option>
                            </select>
                        </div>

                        <h4>Pricing</h4>
                        <div class="input-row">
                            <div class="add_detials">
                                <label class="label_text" for="amount">Monthly Amount</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" class="form-control" name="mamount" id="mamount" required>
                                </div>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="sec_amount">Security Deposit</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" class="form-control" name="samount" id="samount" required>
                                </div>
                            </div>
                            <div class="add_detials">
                                <label class="label_text" for="add_bills">Additional Bills</label>
                                <div class="room_price">
                                    <span class="prefix">Rs</span>
                                    <input type="number" class="form-control" name="abills" id="abills" required>
                                </div>
                            </div>
                        </div>

                        <div class="btn_end">
                            <button class="btn" name="insert" type="submit">Upload</button>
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
        new MultiSelectTag('amenities');
    </script>
</body>
</html>