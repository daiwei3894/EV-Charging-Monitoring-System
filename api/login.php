<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

// Only allow POST requests for login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed"]);
    exit();
}

// Get the posted data
// It could come in as standard form data ($_POST) or as raw JSON body
$data = json_decode(file_get_contents("php://input"));

$uname = $_POST['username'] ?? $data->username ?? '';
$pass  = $_POST['password'] ?? $data->password ?? '';

if (empty($uname) || empty($pass)) {
    http_response_code(400); // Bad Request
    echo json_encode(["status" => "error", "message" => "Username and password are required."]);
    exit();
}

$uname = mysqli_real_escape_string($conn, $uname);

// Query the database
$sql = "SELECT * FROM USER WHERE (EMAIL='$uname' OR USER_ID='$uname' OR NAME='$uname')";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);

    // Verify password
    if (password_verify($pass, $row['PASSWORD']) || $pass === $row['PASSWORD']) {
        // Remove password from the response data for security
        unset($row['PASSWORD']);
        
        http_response_code(200);
        echo json_encode([
            "status" => "success", 
            "message" => "Login successful",
            "user" => [
                "user_id" => $row['USER_ID'],
                "name" => $row['NAME'],
                "role" => strtolower($row['ROLE'])
            ]
        ]);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode(["status" => "error", "message" => "Invalid Credentials"]);
    }
} else {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Invalid Credentials"]);
}
?>
