<?php
session_start();
session_destroy();

header("Location: login.php");
exit;
?>






<!-- 1. 'session_start();': This function initializes the session. Its required at the beginning of the script to access and manipulate session
   variables. In this case, it's necessary to destroy the session.
2. 'session_destroy();': This function destroys all data registered to a session. It effectively logs the user out by removing their session
   data, such as $_SESSION['user_id']. This ensures that the user's login information is erased and they are no longer authenticated on the site.
3. 'header("Location: login.php");': After the session is destroyed, the user is redirected to the login page. This provides a smooth user
   experience, guiding them to the appropriate place to log in again if needed.
.  'exit;': The 'exit' function is called immediately after the header redirection. This is a best practice to stop the execution of any remaining code,
   ensuring that the redirection happens immediately without any additional output.
4. Immediate Logout: The script provides an immediate and clear way to log out, removing session data and redirecting the user to the login page.
   This process is seamless and ensures that the user is securely logged out.
5. Session Management: Proper session management is crucial for security. This script ensures that all session data is completely removed,
   preventing unauthorized access after logout.
.  Preventing Access After Logout: By destroying the session and redirecting the user, this script prevents any access to authenticated
   areas of the site without re-authentication.
6. The script is simple and efficient, performing the logout process in just a few lines of code. Its a good example of how to handle
   user logouts in a straightforward manner, ensuring both security and usability. -->






