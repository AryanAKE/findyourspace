<?php
session_start();
$result = "";
$con = mysqli_connect("localhost", "root", "", "findyourspace");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password']; // Password should be hashed in database

    $stmt = $con->prepare("SELECT * FROM mainuser WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }
    
    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    
    $check_user_run = $stmt->get_result();

    if (mysqli_num_rows($check_user_run) === 1) {
        $row = mysqli_fetch_assoc($check_user_run);

        // Verify password - IMPORTANT: In production, use password_verify() with hashed passwords
        if (isset($row['userpassword']) && $password === $row['userpassword']) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            // Set session variables
            $_SESSION['username'] = $row['username'];
            $_SESSION['loggedin'] = true;
            $_SESSION['userid'] = $row['id'];
            
            // Check for redirect URL
            if (isset($_SESSION['redirect_url'])) {
                $redirect_url = $_SESSION['redirect_url'];
                unset($_SESSION['redirect_url']);
                header('Location: ' . $redirect_url);
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $result = '<div class="alert alert-danger">Invalid username or password</div>';
        }
    } else {
        $result = '<div class="alert alert-danger">Invalid username or password</div>';
    }
    $stmt->close();
}

if (isset($_GET['logout'])) {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
    
    // Redirect to home page
    header('Location: index.php');
    exit();
}

// Close connection at the end of script
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Space - PG & Rental Accommodations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="css/index.css"> -->
    <style>
      * {
    margin: 0;
    padding: 0;
    border: border-box;
    font-family: Arial, Helvetica, sans-serif;
}
html{
    scroll-behavior: smooth;
}

body {
    margin: 0;
}

.header {
    margin: 10px 40px;
    padding: 20px 40px;
    width: 94.5%;
    background-color: rgb(88, 89, 89);
    height: 70px;
    display: flex;
    justify-content: space-between;
    border-radius: 20px 20px 20px 20px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    border-top: none;
    position: fixed;
    transition: all 0.2s ease;
    z-index: 1000;
} 

.header.stretched {
    margin: 0 20px;
    width: 97%;
    background-color: #666;
    border-radius: 0 0px 20px 20px;
}

.logo {
    text-decoration: none;
    color: #fff;
    font-size: 24px;
    font-weight: 750;
    position: relative;
}

.nav {
    width: 60%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.nav a {
    text-decoration: none;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    margin-left: 15px;
    list-style-type: none;
    display: inline-block;
    position: relative;
    text-transform: uppercase;
}

.nav a::after {
    content: '';
    height: 3px;
    width: 0%;
    background: #fff;
    position: absolute;
    left: 0;
    bottom: -2px;
    transition: 0.2s;
}

.nav a:hover::after {
    width: 100%;
}

.nav .search {
    display: flex;
    justify-content: space-around;
    transition: 0.3s;
}

.nav .search:hover,
.nav .search:focus {
    border-radius: 20px;
    border: 0px solid rgb(117, 124, 125);
    box-shadow: 0 5px 15px rgb(0, 0, 0);
}

.nav .search .searchnav:focus {
    border: 0px solid rgb(117, 124, 125);
    box-shadow: 0 5px 15px rgb(0, 0, 0);
}

.nav input {
    outline: none;
    width: 500px;
    height: 20px;
    border-radius: 20px 0 0 20px;
    padding: 16px
}

.nav .navbtn {
    outline: none;
    border-radius: 0 20px 20px 0;
    height: 35px;
    padding: 2px 10px;
    line-height: 30px;
    color: white;
    background: grey;
}

.hero-section {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    position: relative;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 94%;
    border: 0;
    border-radius: 0px 0 40px 40px;
    height: 600px;
}
.hero-section .image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
    border-radius: 0px 0 40px 40px;
}
.hero-section .image img{
    position: absolute;
    width: 100%; 
    height: 100%; 
    object-fit: cover;
    z-index: -1; 
}

.hero-section h2 {
    text-transform: capitalize;
    color: rgb(80, 80, 80);
    text-shadow: 5px 0px 5px #ffffff;
    font-size: 60px;
    font-weight: 800;
    padding: 50px 0;
}

.search-e {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100px;
    width: 50%;
    border-radius: 15px;
    background-color: transparent;
    z-index: 1;
}

.hero-part .select-pg-rent {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 900px;
    height: 40%;
    background: linear-gradient(to bottom, rgb(147, 147, 147), rgb(54, 54, 54));
    border-radius: 20px 20px 0 0;
}

.select-pg-rent h1 {
    text-decoration: none;
    color: #ffffff;
    font-size: 18px;
    font-weight: 600;
    padding: 20px 20px;
    text-shadow: 2px 2px 5px #000000;
}

.hero-section .search-loc {
    outline: none;
    display: flex;
    border-radius: 20px;
    height: 40px;
    transition: 0.3s;
}

.search-loc:hover {
    border-radius: 20px;
    border: 0px solid rgb(117, 124, 125);
    box-shadow: 0 5px 15px rgb(0, 0, 0);
}

.hero-part {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.search-loc select {
    color: rgb(0, 0, 0);
    text-align: center;
    font-weight: 600;
    font-size: 15px;
    outline: none;
    width: 150px;
    border-radius: 0px 0 0 20px;
    transition: border-radius 0.3s;
}

.search-loc:focus {
    border: 0px solid rgb(117, 124, 125);
    box-shadow: 0 5px 15px rgb(0, 0, 0);
}

.search-loc select:focus {
    border-radius: 0px 0px 0px 0px;
}

.search-loc input {
    padding: 10px;
    font-weight: 600;
    outline: none;
    width: 640px;
}

.search-loc button {
    background-color: rgb(187, 185, 185);
    font-size: 15px;
    font-weight: 700;
    padding: 0.5px;
    outline: none;
    width: 110px;
    border-radius: 0 0px 20px 0;
    display: flex;
    justify-content: space-evenly;
    align-items: center;
}

.hero-section .owner-hero {
    padding: 10px 0;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: absolute;
    width: 30%;
    background-color: rgba(255, 255, 255, 0.5);
    border-radius: 20px 20px 0 0;
    margin-top: 560px;
}

.hero-section .owner-hero p {
    color: black;
    font-size: 16px;
    font-weight: 600;
    opacity: 0.8;
    z-index: 10;
}

.hero-section .owner-hero a {
    text-decoration: none;
    z-index: 10;
    color: black;
    font-weight: 800;
    transition: show 0.3s;
}

.hero-section .owner-hero a:hover {
    text-decoration: underline;
}

/* Property Cards Section - Updated */
.explore-head {
    width: 100%;
    position: relative;
    padding: 80px 0px 20px 50px;
    background-color: #E2E7E6;
}

.explore-head h2 {
    font-size: 35px;
    font-weight: 550;
}

.explore-head p {
    font-size: 20px;
    font-weight: 500;
}

.explore-section {
    width: 100%;
    position: relative;
    margin-top: 0px;
    padding: 0 0 50px 0px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-evenly;
    background-color: #E2E7E6;
}

.box {
    margin-top: 50px;
    width: 23%;
    height: 500px;
    border-radius: 10px;
    background-color: #ffffff;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    padding: 0px 0 15px;
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease;
}

.box:hover {
    transform: translateY(-10px);
}

.box-img {
    height: 300px;
    width: 100%;
    background-size: cover;
    background-position: center;
    position: relative;
}

.box-img::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100px;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
}

.box h1 {
    position: absolute;
    top: 20px;
    left: 20px;
    color: #fff;
    padding: 10px;
    background-color: rgb(14, 207, 255);
    border-radius: 5px;
    font-size: 15px;
    font-weight: 600;
    z-index: 2;
}

.box h3 {
    position: absolute;
    bottom: 20px;
    left: 15px;
    border-radius: 8px;
    background-color: #fff;
    font-size: 17px;
    font-weight: 600;
    color: #0bef;
    z-index: 2;
    padding: 2px 5px;
    margin: 0;
}

.box h5 {
    padding: 10px;
    margin-top: 20px;
    font-weight: 600;
    color: rgb(2, 37, 111);
}

.box p {
    padding: 0 10px;
}

.room-dim {
    margin-top: 15px;
    display: flex;
    justify-content: space-around;
    border: 1px solid #0bef;
    border-right: none;
    height: 50px;
    width: 100%;
    border-radius: 5px;
    background-color: rgb(255, 255, 255);
}

.room-dim .dim {
    font-size: 12px;
    color: #0bef;
    text-align: center;
    border-left: 1px solid #0bef;
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.room-dim .box-icon {
    font-size: 15px;
    margin-bottom: 3px;
}

/* Rest of your existing CSS remains unchanged */
.about-section {
    width: 100%;
    position: relative;
    padding: 0 0 50px 0px;
    display: flex;
    flex-direction: column;
    background-color: #E2E7E6;
}

.about-section h2 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    padding: 50px;
    margin-top: 40px;
    width: 50%;
    position: absolute;
    color: rgb(0, 0, 0);
    font-size: 30px;
    font-weight: 700;
    text-align: left;
}

.about-section h3 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    padding: 50px;
    margin-top: 380px;
    position: absolute;
    color: rgb(0, 0, 0);
    font-size: 30px;
    font-weight: 700;
    text-align: left;
}

.about-section h4 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    position: absolute;
    font-size: 30px;
    font-weight: 700;
    padding-left: 50px;
    margin-top: 930px;
    color: rgb(0, 0, 0);
}

.about-section p {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    padding: 50px;
    margin-top: 80px;
    width: 50%;
    position: relative;
    color: rgb(0, 0, 0);
    font-size: 20px;
    font-weight: 500;
    text-align: justify;
}

.about-section .about-img{
    position: absolute;
    transform: translateX(35%);
    margin-top: 50px;
    margin-left: 45%;
    height: 600px;
    width: 600px;
}
.about-section .about-img img{
    position: absolute;
    width:100%; 
    height: 100%; 
    object-fit: cover;
    z-index: -1; 
}

.contact-section {
    width: 100%;
    height: 100%;
    position: relative;
    padding: 0 0 50px 0px;
    display: flex;
    flex-direction: column;
}

.contact-section .contact-img img{
    position: absolute;
    width: 100%;
    height: 100%;
    background-size: cover;
}

.contact-section h2 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    padding: 50px;
    margin-top: 140px;
    width: 100%;
    position: absolute;
    color: rgb(255, 255, 255);
    font-size: 50px;
    font-weight: 700;
    text-align: center;
}

.map-contact{
    margin-top: 400px;
    position: absolute;
    width: 100%;
    height: 400px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-items: center;
}
.map-contact img{
    position: absolute;
    height: 450px;
    width: 60%;
    border-radius: 20px;
}
.map-contact h3 {
    margin-top: 150px;
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    color: rgb(255, 255, 255);
    font-size: 40px;
    font-weight: 700;
    text-shadow: 2px 2px 25px #59abef;
    z-index: 10;
    border: 8px solid #fff;
    box-shadow: 0 0 25px #59abef;
    padding: 20px;
}

.contact-section h5 {
    position: relative;
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    margin-top: 960px;
    padding-right: 100px;
    width: 100%;
    text-align: center;
    font-size: 20px;
    font-style: italic;
    font-weight: 600;
    z-index: 8;
    color: #f9ff4c;
}

.get-touch {
    position: relative;
    z-index: 10;
    display: flex;
    justify-content: center;
    align-items: center;
}

.get-touch p {
    text-align: center;
    font-size: 19px;
    color: #f9ff4c;
    padding: 50px;
}

.get-touch p:nth-child(1) {
    border-right: 2px solid #f9ff4c;
}

.get-touch p:nth-child(3) {
    border-left: 2px solid #f9ff4c;
}

.get-touch span {
    color: #fff;
}

.contact-section h4 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    text-transform: uppercase;
    padding: 50px;
    margin-top: 90px;
    text-align: center;
    color: #fff;
    z-index: 10;
}

.contact-section h6 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    font-style: italic;
    text-transform: capitalize;
    font-size: 25px;
    padding: 20px;
    margin-top: 100px;
    text-align: center;
    color: #fff;
    z-index: 10;
}

.contact-section input {
    margin-bottom: 20px;
    transform: translateX(50%);
    width: 50%;
    z-index: 100;
    border: 2px solid #e0e0e0;
    padding: 8px;
    color: #ffffff;
    font-size: 20px;
    background-color: #cccccc;
    border-radius: 5px;
}

.contact-section .multiline-input {
    transform: translateX(50%);
    width: 50%;
    z-index: 100;
    border: 2px solid #e0e0e0;
    padding: 8px;
    color: #ffffff;
    font-size: 20px;
    background-color: #cccccc;
    border-radius: 5px;
    padding-bottom: 100px;
    resize: none;
    overflow: hidden;
    overflow-wrap: break-word;
    white-space: pre-wrap;
}

.home-sci {
    bottom: 40px;
    width: 170px;
    display: flex;
    justify-content: space-around;
    align-items: center;
    width: 50%;
    transform: translateX(50%);
}

.home-sci a {
    position: relative;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 50px;
    height: 50px;
    background: transparent;
    border: 2px solid #f9ff4c;
    border-radius: 50%;
    font-size: 20px;
    color: #f9ff4c;
    text-decoration: none;
    z-index: 100;
    overflow: hidden;
    transition: 0.5s;
}

.home-content a:hover {
    z-index: 10000;
    color: #081b29;
}

.home-sci a::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0;
    height: 100%;
    background: #f9ff4c;
    z-index: -1;
    transition: 0.5s;
}

.home-sci a:hover::before {
    z-index: 1000;
    width: 100%
}

.login-section {
    z-index: 1;
    width: 100%;
    position: relative;
    padding: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background-color: #E2E7E6;
}

.outer-box {
    display: flex;
    background-color: white;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.outer-background {
    padding: 50px;
    width: 50%;
    background-color: white;
}

.outer-background h1 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    font-weight: 700;
    padding-bottom: 30px;
    padding-top: 20px;
}

.outer-background p {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    font-size: 20px;
    font-weight: 500;
}

.person-img {
    width: 400px;
    height: 370px;
}
.person-img img{
    width: 100%;
    height: 100%;
}

.login-side {
    margin: 80px;
    margin-top: 40px;
    height: 780px;
    display: flex;
    flex-direction: column;
    width: 60%;
    background-color: rgb(222, 222, 222);
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.login-side h3 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    border-radius: 0 10px 10px 0;
    font-size: 30px;
    font-weight: 550;
    background: linear-gradient(to top, #c471f5 0%, #fa71cd 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 190px;
    height: 50px;
    margin-top: 80px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.login-side h2 {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    margin-top: 30px;
    text-align: center;
    font-size: 40px;
    color: black;
    font-weight: 600;
}

.login-side p {
    margin-top: 0px;
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    font-size: 18px;
    text-align: center;
}

.login-side .login-form {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
}

.login-form input {
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    color: rgb(53, 53, 53);
    font-size: 20px;
    font-weight: 500;
    height: 40px;
    padding: 20px;
    margin: 15px;
    width: 80%;
    border: none;
    border-radius: 5px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.login-form button {
    margin-top: 10px;
    font-size: 20px;
    background: linear-gradient(to top, #e5c4f7 0%, #feb8e7 100%);
    border: 2px solid white;
    outline: none;
    width: 80%;
    height: 40px;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.login-side p {
    margin-top: 20px;
}

.login-side p a {
    text-decoration: none;
    color: #f523af;
}

.credit-section{
    z-index: 1;
    width: 100%;
    position: absolute;
    padding: 0px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: #050015;
}

.credit-section .colm{
    margin-top: 50px;
    padding-top: 50px;
    z-index: 10;
    width: 270px;
    height: 60vh;
    display: flex;
    flex-direction: column;
}
.colm .logoc{
    margin-bottom:15px ;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 50px;
     width: 60px;
    background-color:#636363;
    padding: 0;
    border-radius: 50%;
}
.colm h1{
    margin: 30px;
    color: #fff;
    font-weight:600;
    font-size: 25px;
}

.social-credits{
    display: flex;
    justify-content: space-evenly;
}
.social-credits a{
    font-size: 25px;
    color: #fff;
}
.colm h2{
    font-size: 20px;
    font-weight: 500;
    padding: 20px;
    color : #fff;
}
.colm a{
    padding-left:15px;
    text-decoration: none;
    color: #9e9e9e;
}

.colm5{
    display: flex;
}
.colm5 a img{
    margin: 10px;
    height: 40px;
}

@media (max-width: 768px) {
    .header {
        flex-direction: column;
        align-items: flex-start;
        padding: 10px;
    }

    .menu-btn {
        display: block;
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 24px;
        cursor: pointer;
    }

    .nav-links {
        display: none;
        flex-direction: column;
        width: 100%;
        background-color: #f8f9fa;
        padding: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .nav-links a {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .nav-links.active {
        display: flex;
    }

    .hero-section {
        padding: 20px;
    }

    .search-e {
        flex-direction: column;
    }

    .search-loc {
        flex-direction: column;
    }

    .search-loc select,
    .search-loc input,
    .search-loc button {
        width: 100%;
        margin: 5px 0;
    }

    .explore-section {
        grid-template-columns: repeat(1, 1fr);
    }

    .box {
        width: 90%;
        margin: 20px auto;
    }

    .about-section {
        padding: 20px;
    }

    .about-img img {
        width: 100%;
    }

    .contact-section {
        padding: 20px;
    }

    .get-touch {
        flex-direction: column;
    }

    .get-touch p {
        margin: 10px 0;
    }

    .login-section {
        padding: 20px;
    }

    .outer-box {
        flex-direction: column;
    }

    .login-side {
        width: 100%;
    }

    .credit-section {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .colm {
        margin: 10px 0;
    }
}

@media (min-width: 769px) {
    .menu-btn {
        display: none;
    }

    .nav-links {
        display: flex;
    }
}
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
    --light-color: #ecf0f1;
    --dark-color: #2c3e50;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Improved Navbar */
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

.navbar-brand img {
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
}

.profile-icon:hover {
    transform: scale(1.1);
}

.dropdown-menu {
    border: none;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.dropdown-item {
    padding: 0.5rem 1.5rem;
}

.dropdown-item:hover {
    background-color: var(--light-color);
}

.hero-section {
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/main4.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 100px 0;
    text-align: center;
}

.feature-box {
    transition: transform 0.3s;
    margin-bottom: 30px;
    height: 100%;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.feature-box:hover {
    transform: translateY(-10px);
}

.box-img {
    height: 200px;
    background-size: cover;
    background-position: center;
    position: relative;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 20px;
}

.box-img::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
}

.box-img h1,
.box-img h3 {
    position: relative;
    color: white;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
    margin: 0;
    z-index: 1;
}

.box-img h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.box-img h3 {
    font-size: 1.2rem;
}

.login-section {
    background-color: var(--light-color);
    padding: 50px 0;
}

.login-card {
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.login-side {
    padding: 30px;
    background-color: white;
}

.footer {
    background-color: var(--dark-color);
    color: white;
    padding: 50px 0 20px;
}

.footer a {
    color: #bdc3c7;
    text-decoration: none;
}

.footer a:hover {
    color: white;
}

.social-icon {
    color: white;
    font-size: 1.5rem;
    margin-right: 15px;
}

@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0;
    }

    .navbar-nav {
        margin-top: 15px;
    }

    .feature-box {
        margin-bottom: 20px;
    }
}
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-home"></i> Find Your Space
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#explore">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view.php">Find Accommodation</a>
                    </li>
                </ul>

                <!-- Profile Icon with Dropdown -->
                <div class="ms-3 dropdown">
                    <?php if (isset($_SESSION['loggedin'])): ?>
                        <a class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#"
                            id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="profile-icon bg-success">
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            </div>
                            <span class="ms-2 text-white"><?php echo $_SESSION['username']; ?></span>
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
                        <a href="#login" class="nav-link">
                            <i class="fas fa-user me-1"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Find PG/Rent in Your Area</h1>
            <p class="lead mb-5">Discover the perfect place to stay near your college or workplace</p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mb-5">
                <a href="view.php" class="btn btn-primary btn-lg px-4 gap-3">Browse Properties</a>
                <a href="owner_registration1.php" class="btn btn-outline-light btn-lg px-4">List Your Property</a>
            </div>
            <!-- <p class="text-light">Are you an owner? <a href="owner_registration1.php" class="text-warning">Post your
                    property for free</a></p> -->
        </div>
    </section>

    <!-- Featured Properties (Only 3 now) -->
    <section class="py-5" id="explore">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Featured Collection</h2>
                <p class="text-muted">Select the type of accommodation you need</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Property 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-box h-100">
                        <div class="box-img" style="background-image: url('images/pg1.jpg');">
                            <h1>PG for Boys</h1>
                            <h3>₹4,000 - ₹6,000</h3>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Best PGs for Boys</h5>
                            <p class="card-text">Comfortable and affordable PGs with all amenities for male students and
                                professionals.</p>
                            <div class="d-flex justify-content-between text-muted">
                                <span><i class="fas fa-ruler-combined"></i> 1000-2000 sqft</span>
                                <span><i class="fas fa-bed"></i> 2-3 beds</span>
                                <span><i class="fas fa-bath"></i> 1-2 baths</span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="view.php" class="btn btn-sm btn-outline-primary">View Options</a>
                        </div>
                    </div>
                </div>

                <!-- Property 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-box h-100">
                        <div class="box-img" style="background-image: url('images/pg2.webp');">
                            <h1>PG for Girls</h1>
                            <h3>₹5,000 - ₹8,000</h3>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Best PGs for Girls</h5>
                            <p class="card-text">Safe and secure PGs with all amenities specially designed for female
                                students.</p>
                            <div class="d-flex justify-content-between text-muted">
                                <span><i class="fas fa-ruler-combined"></i> 1000-2000 sqft</span>
                                <span><i class="fas fa-bed"></i> 2-3 beds</span>
                                <span><i class="fas fa-bath"></i> 1-2 baths</span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="view.php" class="btn btn-sm btn-outline-primary">View Options</a>
                        </div>
                    </div>
                </div>

                <!-- Property 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-box h-100">
                        <div class="box-img" style="background-image: url('images/flat1.webp');">
                            <h1>Flats</h1>
                            <h3>₹10,000 - ₹25,000</h3>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Best Flats</h5>
                            <p class="card-text">Modern flats with all amenities for those who prefer independent living
                                spaces.</p>
                            <div class="d-flex justify-content-between text-muted">
                                <span><i class="fas fa-ruler-combined"></i> 1000-2000 sqft</span>
                                <span><i class="fas fa-bed"></i> 2-3 beds</span>
                                <span><i class="fas fa-bath"></i> 1-2 baths</span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="view.php" class="btn btn-sm btn-outline-primary">View Options</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="view.php" class="btn btn-primary">View All Properties</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-light" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">About Find Your Space</h2>
                    <p class="lead">Your trusted platform for finding the perfect accommodation</p>
                    <p>Welcome to <strong>Find Your Space</strong>, your go-to platform for finding PG accommodations
                        and rental rooms across various locations. Our mission is to simplify the search for comfortable
                        and affordable living spaces.</p>

                    <div class="accordion mt-4" id="aboutAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#forSeekers">
                                    For Room Seekers
                                </button>
                            </h2>
                            <div id="forSeekers" class="accordion-collapse collapse show"
                                data-bs-parent="#aboutAccordion">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item bg-light"><strong>Wide Selection:</strong> Browse
                                            through comprehensive database of accommodations</li>
                                        <li class="list-group-item bg-light"><strong>Detailed Listings:</strong>
                                            Property descriptions, amenities, photos and reviews</li>
                                        <li class="list-group-item bg-light"><strong>Easy Search:</strong> Advanced
                                            filters for location, budget and preferences</li>
                                        <li class="list-group-item bg-light"><strong>Direct Contact:</strong>
                                            Communicate directly with property owners</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#forOwners">
                                    For Property Owners
                                </button>
                            </h2>
                            <div id="forOwners" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item bg-light"><strong>Simple Listing:</strong>
                                            User-friendly interface to list your property</li>
                                        <li class="list-group-item bg-light"><strong>Broader Reach:</strong> Connect
                                            with large pool of potential tenants</li>
                                        <li class="list-group-item bg-light"><strong>Management:</strong> Keep property
                                            details updated and track inquiries</li>
                                        <li class="list-group-item bg-light"><strong>Free Listing:</strong> Basic
                                            listings are completely free</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <img src="images/aboutus2.webp" alt="About Us" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5" id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Contact Us</h2>
                <p class="lead">Get in touch with our team</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-map-marker-alt fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Address</h5>
                            <p class="card-text">D.H.S.K College<br>Dibrugarh, Assam<br>Pin-786001</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-phone fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Phone</h5>
                            <p class="card-text">+91 9365056857<br>+91 9653824695</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-envelope fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Email</h5>
                            <p class="card-text">findyouspace18@gmail.com<br>aryankumarekka@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Send us a message</h4>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Your Name">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Your Email">
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Subject">
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Our Location</h4>
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.056097944119!2d94.90931431504103!3d26.79218308317734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3740936a9f9e7a9d%3A0x3c9a8a1b9c8b9d9e!2sD.H.S.K%20College!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin"
                                    allowfullscreen="" loading="lazy"></iframe>
                            </div>
                            <div class="mt-4 text-center">
                                <h5>Follow Us</h5>
                                <div class="d-flex justify-content-center mt-3">
                                    <a href="#" class="text-dark mx-3"><i class="fab fa-facebook-f fa-2x"></i></a>
                                    <a href="#" class="text-dark mx-3"><i class="fab fa-twitter fa-2x"></i></a>
                                    <a href="#" class="text-dark mx-3"><i class="fab fa-linkedin-in fa-2x"></i></a>
                                    <a href="#" class="text-dark mx-3"><i class="fab fa-instagram fa-2x"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section class="py-5 bg-light" id="login">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card login-card">
                        <div class="row g-0">
                            <div class="col-md-6 d-none d-md-block">
                                <div class="h-100 d-flex flex-column justify-content-center p-4 text-white"
                                    style="background-color: var(--primary-color);">
                                    <h3 class="mb-4">Find your space in four steps:</h3>
                                    <ol class="ps-3">
                                        <li class="mb-2">Register (if new applicant)</li>
                                        <li class="mb-2">Log in to your account</li>
                                        <li class="mb-2">Navigate to "Find Accommodation"</li>
                                        <li class="mb-2">Select your preferred location</li>
                                        <li>Send booking request to owner</li>
                                    </ol>
                                    <img src="images/person.webp" alt="Person" class="img-fluid mt-4">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-body p-5">
                                    <div class="text-center mb-4">
                                        <h3 class="fw-bold">Welcome Back</h3>
                                        <p class="text-muted">Login to find more information about PG/rental rooms</p>
                                    </div>

                                    <?php
                                    // Display error message if login failed
                                    if (!empty($result)) {
                                        echo $result;
                                    }
                                    ?>

                                    <form method="post" action="#login">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                required>
                                        </div>
                                        <div class="mb-4">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                required>
                                        </div>
                                        <div class="d-grid mb-3">
                                            <button type="submit" name="login" class="btn btn-primary">Login</button>
                                        </div>
                                        <div class="text-center">
                                            <p class="mb-0">Don't have an account? <a href="Registration.php">Register
                                                    here</a></p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>