<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!-- 1. Server Information:
    . '$servername = "localhost";': Specifies the database server. Here, "localhost" indicates that the database is hosted on the same server as the PHP script.
    . '$username = "root";': The username for connecting to the MySQL database. In a local environment, "root" is commonly used.
    . '$password = "";': The password for the database user. It's empty here, which is typical in local development environments but should be set in production for security.
    . '$dbname = "testdb";': The name of the database you want to connect to.
2. The script uses the 'new mysqli()' function to create a connection to the MySQL database. This function takes the server name, username, password, and database name as parameters.
3. Connection Error Check:
    . The script checks if the connection is successful using '$conn->connect_error'.
    . If there's an error in establishing the connection, the script uses 'die()' to stop execution and displays an error message: '"Connection failed: " . $conn->connect_error'.
4. Error Reporting: Using 'die()' for handling connection errors is simple and effective for small projects or local development. However, in a production environment,
   consider logging errors rather than displaying them to users, to avoid exposing sensitive information.
5. Modularity: This connection script can be included in other PHP files using 'include' or 'require', promoting code reusability and making it easier to manage database
   connections across the application.
6. Credentials Management: While it's common to hardcode database credentials in a local environment, in a production environment,
   it's recommended to use environment variables or secure credential management systems.
7. Error Handling: The error handling here is basic but ensures that any connection issues are immediately reported, preventing further execution of the script with a broken connection.
8. The connection script is simple and can easily be extended to handle more complex scenarios, such as connecting to multiple databases or using persistent connections. -->



