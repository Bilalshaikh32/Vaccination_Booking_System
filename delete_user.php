<?php
include('config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete related records from bookings first
    $deleteBookings = "DELETE FROM `bookings` WHERE user_id='$id'";
    mysqli_query($conn, $deleteBookings);
    
    // Then delete the user
    $deleteUser = "DELETE FROM `users` WHERE id='$id'";
    if (mysqli_query($conn, $deleteUser)) {
        echo "User and related bookings deleted successfully.";
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }

    header("Location: admin.php");
    exit();
}
?>
