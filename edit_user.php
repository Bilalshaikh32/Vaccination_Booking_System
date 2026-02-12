<?php
// edit_user.php

include('config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch the user details
    $select = "SELECT * FROM `users` WHERE id='$id'";
    $result = mysqli_query($conn, $select);
    $user = mysqli_fetch_assoc($result);

    // If the form is submitted, update the user
    if (isset($_POST['update'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];

        // Update query
        $update = "UPDATE `users` SET username='$username', email='$email' WHERE id='$id'";

        if (mysqli_query($conn, $update)) {
            echo "User updated successfully.";
        } else {
            echo "Error updating user: " . mysqli_error($conn);
        }

        // Redirect back to the admin page
        header("Location: admin.php");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit User</title>
</head>
<body>

<div class="container">
    <h2>Edit User</h2>
    <form action="" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" value="<?php echo $user['username']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?php echo $user['email']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
