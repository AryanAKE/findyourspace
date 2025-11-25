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

// Get form data
$pid = $_POST['pid'];
$pname = $_POST['pname'];
$state = $_POST['state'];
$district = $_POST['district'];
$city = $_POST['city'];
$pin_code = $_POST['pin_code'];
$landmark = $_POST['landmark'];
$faddress = $_POST['faddress'];
$gender = $_POST['gender'];
$htype = $_POST['htype'];
$troom = $_POST['troom'];
$aroom = $_POST['aroom'];
$oroom = $_POST['oroom'];
$ftype = $_POST['ftype'];
$amenities = implode(', ', $_POST['amenities']);
$mamount = $_POST['mamount'];
$samount = $_POST['samount'];
$abills = $_POST['abills'];

// Update query
$update_query = "UPDATE addroom SET 
    pname = '$pname', 
    state = '$state', 
    district = '$district', 
    city = '$city', 
    pin_code = '$pin_code', 
    landmark = '$landmark', 
    faddress = '$faddress', 
    gender = '$gender', 
    htype = '$htype', 
    troom = '$troom', 
    aroom = '$aroom', 
    oroom = '$oroom', 
    ftype = '$ftype', 
    amenities = '$amenities', 
    mamount = '$mamount', 
    samount = '$samount', 
    abills = '$abills' 
WHERE pid = '$pid'";

if (mysqli_query($con, $update_query)) {
    echo "Record updated successfully";
    header('Location: owner_view.php');

} else {
    echo "Error updating record: " . mysqli_error($con);
}

mysqli_close($con);
?>