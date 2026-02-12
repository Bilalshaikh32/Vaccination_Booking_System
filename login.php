<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();
        
        if (password_verify($password, $hashed_password)) {
            session_start();
            $_SESSION['user_id'] = $id;
            echo "<script>alert('Login successful! Redirecting to ViewWeb...'); window.location.href='ViewWeb.php';</script>";
        }
        else {
            echo "<script> alert('Incorrect Password.')</script>";
        }

    } else {
        echo "<script> alert('No user found with that Username.')</script>";
    }

    $stmt->close();
}

$conn->close();
?>








<!-- 1. 'include('config.php');': This line includes the configuration file, which establishes the database connection, allowing the script to interact with the database.
2. Checking Request Method:
  . The script first checks if the form was submitted using the 'POST' method ('$_SERVER['REQUEST_METHOD'] == 'POST'').
    This ensures that the script only processes data when the form is submitted.
3. Username and Password:
  . The script captures the 'username' and 'password' from the form inputs via '$_POST['username']' and '$_POST['password']'.
4. Secure Query Preparation:
  . The script uses a prepared statement to safely execute the SQL query: 'SELECT id, password FROM users WHERE username = ?'.
   This prevents SQL injection by separating the SQL code from the user-provided input.
. Binding Parameters:
  . The 'bind_param("s", $username)' function binds the 'username' parameter to the SQL query, where 's' indicates that the parameter is a string.
5. Executing and Storing Results:
  . The script executes the prepared statement and stores the result set using '$stmt->store_result()'. This allows for checking if any rows were returned.
. Checking If User Exists:
  . The script checks if a user with the provided username exists by verifying if '$stmt->num_rows > 0'. If a user is found, the script proceeds to verify the password.
. Binding Result Variables:
  . The 'bind_result($id, $hashed_password)' function binds the returned 'id' and 'hashed_password' values to variables for further processing.
6. Verifying the Password:
  . The script uses 'password_verify($password, $hashed_password)' to compare the provided password with the hashed password stored in the database.
   This function is secure and ensures that passwords are compared correctly.
. Session Management:
  . If the password is correct, the script starts a session ('session_start()') and stores the user's 'id' in '$_SESSION['user_id']'.
   This allows the user to stay logged in across different pages.
7. Success and Redirection:
  . If the login is successful, the script uses JavaScript to display a success alert and redirects the user to 'ViewWeb.php' using 'window.location.href'.
. Handling Incorrect Passwords:
  . If the password is incorrect, an alert is displayed indicating that the password is wrong.
. Handling Nonexistent Users:
  . If no user is found with the provided username, an alert is displayed indicating that the username does not exist.
8. Statement and Connection Closure:
  . The script closes the prepared statement with '$stmt->close()' and the database connection with '$conn->close()'.
   This is important for freeing up resources and ensuring that the script runs efficiently.
9. SQL Injection Prevention:
  . The use of prepared statements ('$stmt->prepare()' and '$stmt->bind_param()') prevents SQL injection attacks, making the script more secure.
. Password Hashing:
  . The script assumes that passwords are stored in the database in a hashed format, which is a best practice for securing user credentials.
   'password_verify()' is used to safely check the password against the hashed value.
10. Immediate Feedback:
  . The script provides immediate feedback to the user through alerts, which enhances the user experience by clearly communicating the outcome of the login attempt.
11. The script is modular, making it easy to integrate into a larger application. It focuses solely on the login functionality,
  which can be reused across different parts of a web application. -->










<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <style>
            /* From Uiverse.io by Yaya12085 */ 
            @import url('https://fonts.googleapis.com/css2?family=AR+One+Sans:wght@400;600&family=Heebo&family=Lato&family=Outfit&family=Poppins:wght@300;400;500&display=swap');

            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            .header{
                width: 100%;
                background-image: linear-gradient(to right,rgba(223, 223, 223, 0.3) , rgba(194, 194, 194, 0.3));
            }

            body{
                background-color: #d6dce0;
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(rgba(73, 73, 73, 0.7), rgba(73, 73, 73, 0.7)), url(images/Hospital.jpg) center center;
            }
        
.form-container {
  width: 320px;
  border-radius: 0.75rem;
  background-color: rgb(209, 209, 209);
  padding: 2rem;
  color: black;
  box-shadow: 0px 0px 12px black;
}

.title {
  text-align: center;
  font-size: 1.5rem;
  line-height: 2rem;
  font-weight: 700;
}

.form {
  margin-top: 1.5rem;
}

.input-group {
  margin-top: 0.25rem;
  font-size: 0.875rem;
  line-height: 1.25rem;
}

.input-group label {
  display: block;
  color: black;
  margin-bottom: 4px;
}

.input-group input {
  width: 100%;
  border-radius: 0.375rem;
  border: 1px solid white;
  outline: 0;
  background-color: white;
  padding: 0.75rem 1rem;
  color: black;
}

.input-group input:focus {
  border-color: aqua;
}

.forgot {
  display: flex;
  justify-content: flex-end;
  font-size: 0.75rem;
  line-height: 1rem;
  color: rgba(156, 163, 175,1);
  margin: 8px 0 14px 0;
}

.forgot a,.signup a {
  color: black;
  text-decoration: none;
  font-size: 14px;
}

.forgot a:hover, .signup a:hover {
  text-decoration: underline rgba(167, 139, 250, 1);
}

.sign {
  display: block;
  width: 100%;
  background-color: #086CD0;
  padding: 0.75rem;
  text-align: center;
  color: white;
  border: none;
  border-radius: 0.375rem;
  font-weight: 600;
  margin-top: 20px;
}

.social-message {
  display: flex;
  align-items: center;
  padding-top: 1rem;
}

.line {
  height: 1px;
  flex: 1 1 0%;
  background-color: black;
}

.social-message .message {
  padding-left: 0.75rem;
  padding-right: 0.75rem;
  font-size: 0.875rem;
  line-height: 1.25rem;
  color: black;
}

.social-icons {
  display: flex;
  justify-content: center;
}

.social-icons .icon {
  border-radius: 0.125rem;
  padding: 0.75rem;
  border: none;
  background-color: transparent;
  margin-left: 8px;
}

.social-icons .icon svg {
  height: 1.25rem;
  width: 1.25rem;
  fill: black;
}

.signup {
  text-align: center;
  font-size: 0.75rem;
  line-height: 1rem;
  color: black;
}

#main{
    margin: auto;
    margin-top: 100px;
}

.footer{
    padding: 80px 13% 70px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, auto));
    gap: 3.5rem;
    background: #180b0d;
    margin-top: 60px;
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url(footer_img.jpg) center center;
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


<section class="header">
    <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Vaccination Booking System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
    aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Info</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Booking</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Logout</a>
        </li>
        
      </ul>
      
    </div>
  </div>
</nav>
    </div>
</section>


<!-- Login Form -->


<div class="form-container" id="main">
	<p class="title">Login</p>
	<form class="form" method="post">
		<div class="input-group">
			<label for="username">Username</label>
			<input type="text" name="username" id="username" placeholder="" required>
		</div>
		<div class="input-group">
			<label for="password">Password</label>
			<input type="password" name="password" id="password" placeholder="" required>
		</div>
		<button class="sign" name="btn">Sign in</button>
	</form>
	<div class="social-message">
		<div class="line"></div>
		<p class="message">Login with social accounts</p>
		<div class="line"></div>
	</div>
	<div class="social-icons">
		<button aria-label="Log in with Google" class="icon">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-5 h-5 fill-current">
				<path d="M16.318 13.714v5.484h9.078c-0.37 2.354-2.745 6.901-9.078 6.901-5.458 0-9.917-4.521-9.917-10.099s4.458-10.099 9.917-10.099c3.109 0 5.193 1.318 6.38 2.464l4.339-4.182c-2.786-2.599-6.396-4.182-10.719-4.182-8.844 0-16 7.151-16 16s7.156 16 16 16c9.234 0 15.365-6.49 15.365-15.635 0-1.052-0.115-1.854-0.255-2.651z"></path>
			</svg>
		</button>
		<button aria-label="Log in with Twitter" class="icon">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-5 h-5 fill-current">
				<path d="M31.937 6.093c-1.177 0.516-2.437 0.871-3.765 1.032 1.355-0.813 2.391-2.099 2.885-3.631-1.271 0.74-2.677 1.276-4.172 1.579-1.192-1.276-2.896-2.079-4.787-2.079-3.625 0-6.563 2.937-6.563 6.557 0 0.521 0.063 1.021 0.172 1.495-5.453-0.255-10.287-2.875-13.52-6.833-0.568 0.964-0.891 2.084-0.891 3.303 0 2.281 1.161 4.281 2.916 5.457-1.073-0.031-2.083-0.328-2.968-0.817v0.079c0 3.181 2.26 5.833 5.26 6.437-0.547 0.145-1.131 0.229-1.724 0.229-0.421 0-0.823-0.041-1.224-0.115 0.844 2.604 3.26 4.5 6.14 4.557-2.239 1.755-5.077 2.801-8.135 2.801-0.521 0-1.041-0.025-1.563-0.088 2.917 1.86 6.36 2.948 10.079 2.948 12.067 0 18.661-9.995 18.661-18.651 0-0.276 0-0.557-0.021-0.839 1.287-0.917 2.401-2.079 3.281-3.396z"></path>
			</svg>
		</button>
		<button aria-label="Log in with GitHub" class="icon">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-5 h-5 fill-current">
				<path d="M16 0.396c-8.839 0-16 7.167-16 16 0 7.073 4.584 13.068 10.937 15.183 0.803 0.151 1.093-0.344 1.093-0.772 0-0.38-0.009-1.385-0.015-2.719-4.453 0.964-5.391-2.151-5.391-2.151-0.729-1.844-1.781-2.339-1.781-2.339-1.448-0.989 0.115-0.968 0.115-0.968 1.604 0.109 2.448 1.645 2.448 1.645 1.427 2.448 3.744 1.74 4.661 1.328 0.14-1.031 0.557-1.74 1.011-2.135-3.552-0.401-7.287-1.776-7.287-7.907 0-1.751 0.62-3.177 1.645-4.297-0.177-0.401-0.719-2.031 0.141-4.235 0 0 1.339-0.427 4.4 1.641 1.281-0.355 2.641-0.532 4-0.541 1.36 0.009 2.719 0.187 4 0.541 3.043-2.068 4.381-1.641 4.381-1.641 0.859 2.204 0.317 3.833 0.161 4.235 1.015 1.12 1.635 2.547 1.635 4.297 0 6.145-3.74 7.5-7.296 7.891 0.556 0.479 1.077 1.464 1.077 2.959 0 2.14-0.020 3.864-0.020 4.385 0 0.416 0.28 0.916 1.104 0.755 6.4-2.093 10.979-8.093 10.979-15.156 0-8.833-7.161-16-16-16z"></path>
			</svg>
		</button>
	</div>
	<p class="signup">Don't have an account?
		<a rel="noopener noreferrer" href="register.php" class="">Sign up</a>
	</p>
</div>

<section class="footer">
        <div class="footer-content">
          <h2>Vaccination Booking System</h2>
          <p>We are committed as primary healthcare professionals to help our clients resume their lifelong pursuit of health, fitness, and well-being.</p>
          <div class="icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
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
</body>
</html>
