<?php

header("Access-Control-Allow-Origin: *"); // Allow any domain to access the API (CORS)
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // Allowed HTTP methods
header("Access-Control-Max-Age: 3600"); // Cache preflight request for 1 hour
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
