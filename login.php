<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";  // Change this if you have a different MySQL password
$dbname = "login_system"; // Name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check if the user exists in the database
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the row data
        $row = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Start session and redirect based on user type
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role']; // Admin or User

            if ($row['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
        } else {
            header("Location: index.html?error=Invalid Password");
        }
    } else {
        header("Location: index.html?error=User not found");
    }

    $conn->close();
}
?>
