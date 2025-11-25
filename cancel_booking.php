<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['loggedin'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$booking_id = $_GET['id'] ?? null;
if (!$booking_id) {
    echo json_encode(['success' => false, 'message' => 'No booking ID provided']);
    exit;
}

$con = mysqli_connect("localhost", "root", "", "findyourspace");
if (!$con) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Verify the booking belongs to the logged-in user
$user_id = $_SESSION['userid'];
$check_query = "SELECT * FROM bookings WHERE bid = $booking_id AND userid = $user_id";
$check_result = mysqli_query($con, $check_query);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Booking not found or not authorized']);
    exit;
}

// Update booking status to Cancelled
$update_query = "UPDATE bookings SET status = 'Cancelled' WHERE bid = $booking_id";
if (mysqli_query($con, $update_query)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
}

mysqli_close($con);
?>