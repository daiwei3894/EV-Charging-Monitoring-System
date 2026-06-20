<?php
$servername = "localhost";
$username = "root";
$password = "";      // Default Wamp password is empty
$dbname = "evo_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Un-comment the line below to test, then comment it back for the real app
// echo "Connected successfully"; 
?>