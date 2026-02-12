<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


?>

<!-- 
1. 'session_start();': This function starts a session or resumes the current one. It is necessary to access session
   variables, such as '$_SESSION['user_id']', which are used to track whether a user is logged in.
2. Session Variable Check:
   . The script checks if the '$_SESSION['user_id']' is set using 'if (!isset($_SESSION['user_id']))'. This variable
    is typically set during the login process to identify the currently logged-in user.
   . If $_SESSION['user_id'] is not set, it indicates that the user is not logged in.
3. Redirection to Login Page:
   . If the '$_SESSION['user_id']' is not set (meaning the user is not authenticated), the script redirects the user
    to the 'login.php' page using 'header("Location: login.php");'. This ensures that only logged-in users can access
    the page where this script is included.
.  Stopping Script Execution:
   .The 'exit;' statement is used immediately after the redirection. This prevents any further code on the page from
    executing after the redirect, ensuring that the user is properly redirected without any additional output or 
    processing.
4. Protecting Sensitive Pages:
   . This script is typically included at the top of pages that require user authentication. By ensuring that only
    authenticated users can access these pages, it protects sensitive information and functionality from unauthorized
    users.
5. Session Management:
   . Proper session management is crucial for maintaining user security. By checking for '$_SESSION['user_id']', the 
   script ensures that only users who have successfully logged in can proceed, preventing unauthorized access.
.  Preventing Direct Access:
   . By redirecting unauthenticated users to the login page, this script prevents users from bypassing the login 
   process by directly accessing restricted URLs.
6. Seamless Authentication Flow:
   . For authenticated users, the script is transparent—they won't notice it unless they're not logged in. For 
   unauthenticated users, it smoothly redirects them to the login page, providing a clear path to access the 
   restricted content.
7. Easy to Implement:
   . The script is simple and can be easily reused across different pages of a web application to enforce 
   authentication. Its straightforward logic makes it easy to understand and maintain. -->





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
    href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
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
        position: fixed;
        width: 100%;
        top: 0px;
    }

    #navbar{
        color: white;
    }

    #navbarDropdown{
        color: white;
    }

    /* Home Page Slider */

    #carouselExampleCaptions{
        margin-top: 55px;
    }

    #slides_1{
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(./images/hospital_2.jpg) center center;
        height: 900px;
    }
    #slides_2{
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(./images/hospital_3.jpg) center center;
        height: 900px;
    }
    #slides_3{
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(./images/hospital_4.jpg) center center;
        height: 900px;
    }

    .carousel-caption {
        position: absolute;
        top: 62%;
        left: 10%;
        transform: translateY(-50%);
        text-align: center;
    }

    .carousel-caption h1 {
        font-size: 3rem;
        color: #fff;
    }

    .carousel-caption p {
        font-size: 1.8rem;
        color: #fff;
        text-align: center;
    }

    .btnn {
        font-size: 1.2rem;
        padding: 1rem 2.5rem;
        border: none;
        outline: none;
        border-radius: 0.4rem;
        cursor: pointer;
        text-transform: uppercase;
        background-color: #107ce7;
        color: rgb(234, 234, 234);
        font-weight: 700;
        transition: 0.6s;
        box-shadow: 0px 0px 60px #1f4c65;
        -webkit-box-reflect: below 10px linear-gradient(to bottom, rgba(0, 0, 0, 0.0), rgba(0, 0, 0, 0.4));
    }

    .btnn:hover {
        background: #086cd0;
    }

    #slider{
        margin-left: 65px;
    }


     /* About us */

    .maintain{
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    .profile-container {
        display: flex;
        align-items: center;
        padding: 20px;
    }
    .profile-image {
        max-width: 400px;
        max-height: 400px;
        margin-right: 40px;
    }
    .profile-content {
        max-width: 600px;
    }
    .profile-content h2 {
        margin: 0;
        font-size: 30px;
        font-weight: bold;
        color: #142640;
    }
    .profile-content p {
        font-size: 16px;
        line-height: 1.5;
        color: #555;
    }


    .features_main{
        background-color: rgb(245, 245, 230);
        margin-top: 50px;
    }
    .features {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 50px 20px;
    }
    .feature-item {
        text-align: center;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .feature-item img {
        max-width: 50px;
        margin-bottom: 20px;
    }
    .feature-item h3 {
        font-size: 18px;
        margin-bottom: 10px;
        color: #2b385b;
    }
    .feature-item p {
        font-size: 14px;
        color: #5a6f8f;
    }

    .con{
        font-weight: bold;
    }

        /* Information */

    #boxicon_icons{
        font-size: 50px;
        margin-bottom: 10px;
        margin-top: 25px;
    }

        /* Footer */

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


    </style>
    <title>Vaccination Booking System</title>
    </head>
<body>


    <!-- Navbar -->

<div id="home"></div>
    <section class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light ">
                <div class="container-fluid">
                    <a class="navbar-brand" href="Home.html" style="color:white;">Vaccination Booking System</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#home" id="navbar">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#info_page" id="navbar">Info</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#about_us" id="navbar">About Us</a>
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



    <!-- Slider_For_Images -->



    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="" class="d-block w-100" alt="..." id="slides_1">
                <div class="carousel-caption d-none d-md-block" id="slider">
                    <h1>Online vaccination scheduling Website.</h1>
                    <p>Empower patients to self-book their vaccination appointments online.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="" class="d-block w-100" alt="..." id="slides_2">
                <div class="carousel-caption d-none d-md-block" id="slider">
                    <h1>Treat more patients with a vaccine scheduling system</h1>
                    <p>Dynamic online scheduling helps develop an efficient patient flow.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="" class="d-block w-100" alt="..." id="slides_3">
                <div class="carousel-caption d-none d-md-block" id="slider">
                    <h1>Integrate your favorite apps.</h1>
                    <p>Create connections that last by personalizing how you engage with your audience and vice versa.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- information -->

    <div id="info_page"></div>


<div class="features_main">
    <div class="features">
        <div class="feature-item">
            <!-- <img src="icon-booking.png" alt="Accept bookings"> -->
            <i class='bx bx-calendar'  id="boxicon_icons"></i>
            <h3>Accept bookings around-the-clock</h3>
            <p>Enable your patients to confirm appointments 24/7. Display your availability online and make it simple to select a convenient time.</p>
        </div>
        <div class="feature-item">
            <!-- <img src="icon-no-show.png" alt="Reduce no-shows"> -->
            <i class='bx bxs-conversation' id="boxicon_icons"></i>
            <h3>Reduce no-shows across branches</h3>
            <p>Automate personalized email and text reminders for every booking. Ensure your patients remember the where-and-when of their appointment.</p>
        </div>
        <div class="feature-item">
            <!-- <img src="icon-sanitization.png" alt="Ringfence time"> -->
            <i class='bx bx-alarm'  id="boxicon_icons"></i>
            <h3>Ringfence time for sanitization</h3>
            <p>Add buffer time between appointments so your staff can clean and prep spaces for next patients. Maintain a window to follow safety protocols.</p>
        </div>
        <div class="feature-item">
            <!-- <img src="icon-guidelines.png" alt="Provide guidelines"> -->
            <i class='bx bxs-book-bookmark'  id="boxicon_icons"></i>
            <h3>Provide guidelines in advance</h3>
            <p>Display custom <a href="#">T&amp;Cs</a> on your Booking Page. Give patients essential information prior to confirming appointments, so they arrive prepared.</p>
        </div>
        <div class="feature-item">
            <!-- <img src="icon-analytics.png" alt="Access appointment analytics"> -->
            <i class='bx bx-bookmarks'  id="boxicon_icons"></i>
            <h3>Access appointment analytics</h3>
            <p>Download time-specific statistics to track resources and future-plan. View number of vaccinations administered, weekly revenue, and more.</p>
        </div>
        <div class="feature-item">
            <!-- <img src="icon-payment.png" alt="Accept contactless payments"> -->
            <i class='bx bxs-wallet'  id="boxicon_icons"></i>
            <h3>Accept contactless online payments</h3>
            <p>Give your patients the option to pay in advance, directly through your Booking Page. Take deposits or full payments via <a href="#">Stripe</a> or <a href="#">Square</a>.</p>
        </div>
    </div>
</div>


    <!-- About Us -->

    <div id="about_us"></div>
<div class="maintain">
    <div class="profile-container">
        <img src="images/image_1.jpg" alt="Profile Image" class="profile-image">
        <div class="profile-content">
            <h2>Set up an online vaccine booking system.</h2>
            <br>
            <p>Eliminate queues and wait times with a vaccine allocation planner.
                <a href="">Enable patients to self-book</a> specific appointment slots online.
                Whether booking a flu-shot or travel vaccine, your patients can
                <span class="con">select from your custom service list and confirm right away.</span></p>
        </div>
    </div>
</div>
<div class="maintain">
    <div class="profile-container">
    <div class="profile-content">
            <h2>Schedule multiple follow-ups in one go.</h2>
            <br>
            <p>Book a series of appointments for patients who require more than
                one round of vaccination. Once an appointment <a href="">is set to repeat</a>
                - no matter how far ahead - you and your patient receive <span class="con">automatic
                reminders.</span> Ensure double-dose vaccines are given in the required
                time frame and patients aren’t kept waiting.</p>
            </div>
        <img src="images/image_2.jpg" alt="Profile Image" class="profile-image">
    </div>
</div>
<div class="maintain">
    <div class="profile-container">
        <img src="images/image_3.jpg" alt="Profile Image" class="profile-image">
        <div class="profile-content">
            <h2>Provide secure online payment options.</h2>
            <br>
            <p>Decrease in-person contact and increase patients’ commitment to 
                attend appointments. Connect your Booking Page with <a href="">Stripe</a> or 
                <a href="">Square</a> and <span class="con">request payment in advance</span> to confirm appointments. 
                With prepayment, you can avoid overcrowding after treatments 
                take place at your branch.</p>
        </div>
    </div>
</div>


    <!-- Footer -->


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
