<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/config.php';
$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT username FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($username);
$accountExists = $stmt->fetch();
$stmt->close();
if (!$accountExists) {
    unset($_SESSION['user_id']);
    header('Location: login.php');
    exit;
}

$_SESSION['booking_token'] ??= bin2hex(random_bytes(32));
$success = $_SESSION['booking_success'] ?? false;
unset($_SESSION['booking_success']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = static fn(string $key): string =>
        is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    $first = $field('first_name');
    $last = $field('last_name');
    $phone = $field('phone_no');
    $date = $field('booking_date');
    $time = $field('booking_time');
    $resource = $field('resource');
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!hash_equals($_SESSION['booking_token'], $field('booking_token'))) {
        http_response_code(400);
        $error = 'Please reload the form before booking.';
    } elseif ($first === '' || strlen($first) > 100 || $last === '' || strlen($last) > 100 ||
        !preg_match('/^[+()0-9 .-]{3,32}$/D', $phone) || !preg_match('/[0-9]/', $phone) ||
        !$parsed || $parsed->format('Y-m-d') !== $date ||
        !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time) ||
        $resource === '' || strlen($resource) > 120) {
        $error = 'Enter a name, phone number, valid date and time, and a resource.';
    } else {
        $stmt = $conn->prepare('INSERT INTO bookings (user_id, first_name, last_name, phone_no, booking_date, booking_time, resource) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssss', $userId, $first, $last, $phone, $date, $time, $resource);
        $stmt->execute();
        $stmt->close();
        $_SESSION['booking_success'] = true;
        header('Location: book.php', true, 303);
        exit;
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=AR+One+Sans:wght@400;600&family=Heebo&family=Lato&family=Outfit&family=Poppins:wght@300;400;500&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8fafd;
    color: #333;
}

    /* navbar */

.header{
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7));
}

#navbar{
    color: white;
}

#navbarDropdown{
    color: white;
}

.signup-container {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    width: 100%;
    max-width: 400px;
    text-align: center;
    margin: auto;
    margin-top: 60px;
}

.signup-container h1 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.signup-container p {
    font-size: 14px;
    color: #777;
    margin-bottom: 20px;
}

.signup-container a {
    color: #f39c12;
    text-decoration: none;
}

.signup-container form {
    width: 100%;
}

.input-group {
    margin-bottom: 15px;
    text-align: left;
}

.input-group label {
    display: block;
    font-size: 12px;
    color: #555;
    margin-bottom: 5px;
}

.input-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
}

.checkbox-group {
    text-align: left;
    margin-bottom: 15px;
}

.checkbox-group input {
    margin-right: 5px;
}

.checkbox-group label {
    font-size: 12px;
    color: #555;
}

.checkbox-group a {
    color: #f39c12;
}

button {
    width: 100%;
    padding: 10px;
    background-color: #f39c12;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background-color: #e67e22;
}

.footer{
    padding: 80px 13% 70px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, auto));
    gap: 3.5rem;
    background: #180b0d;
    margin-top: 60px;
    background: #142640;
    background-size: cover;
    background-repeat: no-repeat;
}

.footer h2{
    color: #fff;
}

.footer-contect h4{
    color: #fff;
    font-size: 20px;
}

.logoforfooter{
    height: 50px;
}

.footer-contect li{
    list-style: none;
    padding-top: 20px;
}

.footer-contect li a{
    display: block;
    color: #d6d6d6;
    font-size: 15px;
    font-weight: 400;
    text-decoration: none;
    transition: all .40s ease;
}

.footer-contect li a:hover{
    transform: translateY(-3px) translateX(-5px);
    color: #fff;
}

.footer p{
    color: #d6d6d6;
    font-size: 16px;
    line-height: 30px;
    margin: 20px 0;
}

.icons a{
    display: inline-block;
    font-size: 22px;
    color: #d6d6d6;
    margin-right: 17px;
    transition: all .40s ease;
}

.icons a:hover{
    color: #fff;
    transform: translateY(-5px);
}
#btn{
    width: 100%;
    padding-bottom: 5px;
    padding-top: 5px;
    background-color: #f39c12;
    border: none;
    color: white;
}
    </style>
    <title>Sign Up Form</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div id="home"></div>
    <section class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light ">
                <div class="container-fluid">
                    <a class="navbar-brand" href="Home.html" style="color:white;">Welcome <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="ViewWeb.php" id="navbar">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="ViewWeb.php" id="navbar">Info</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="ViewWeb.php" id="navbar">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="book.php" id="navbar">Booking</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php" id="navbar">Logout</a>
                            </li>

                        </ul>

                    </div>
                </div>
            </nav>
        </div>
    </section>
    <div class="signup-container">
        <h1>Booking Page</h1>
        
        <p>Done Your Booking</p>
        
        <form method="post">
            <?php if ($success): ?><p role="status">Demo booking saved.</p><?php endif; ?>
            <?php if ($error): ?><p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <input type="hidden" name="booking_token" value="<?= htmlspecialchars($_SESSION['booking_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="input-group">
                <label for="first-name">First Name</label>
                <input type="text" id="first-name" placeholder="First Name" name="first_name" required>
            </div>
            <div class="input-group">
                <label for="last-name">Last Name</label>
                <input type="text" id="last-name" placeholder="Last Name" name="last_name" required>
            </div>
            <div class="input-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" placeholder="Phone" name="phone_no" required>
            </div>
            <div class="input-group">
                <label for="booking-date">Date</label>
                <input type="date" id="booking-date" name="booking_date" required>
            </div>
            <div class="input-group">
                <label for="booking-time">Time</label>
                <input type="time" id="booking-time" name="booking_time" required>
            </div>
            <div class="input-group">
                <label for="resource">Demo resource</label>
                <input type="text" id="resource" placeholder="Demo resource" name="resource" required>
            </div>
            
            <!-- <button type="submit" value="Book Now">Sign Up</button> -->
            <input type="submit" value="Book Now" id="btn">

        </form>
    </div>
    <section class="footer">
        <div class="footer-content">
          <h2>Vaccination Booking System</h2>
          <p>We are committed as primary healthcare professionals to help our clients resume their lifelong pursuit of health, fitness, and well-being.</p>
          <div class="icons">
            <a href="#"><i class='bx bxl-facebook-circle'></i></a>
            <a href="#"><i class='bx bxl-twitter' ></i></a>
            <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            <a href="#"><i class='bx bxl-youtube' ></i></a>
          </div>
        </div>
        <div class="footer-contect">
          <h4>Projects</h4>
          <li><a href="#">Houses</a></li>
          <li><a href="#">Rooms</a></li>
          <li><a href="#">Flats</a></li>
          <li><a href="#">Appartments</a></li>
        </div>
        <div class="footer-contect">
          <h4>Company</h4>
          <li><a href="#">How we Work</a></li>
          <li><a href="#">Capital</a></li>
          <li><a href="#">Security</a></li>
          <li><a href="#">Sellings</a></li>
        </div>
        <div class="footer-contect">
          <h4>Movement</h4>
          <li><a href="#">Movement</a></li>
          <li><a href="#">Support Us</a></li>
          <li><a href="#">Pricing</a></li>
          <li><a href="#">Renting</a></li>
        </div>
        <div class="footer-contect">
          <h4>Help</h4>
          <li><a href="#">Privacy</a></li>
          <li><a href="#">Condition</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">FAQs</a></li>
        </div>
      </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

</body>
</html>