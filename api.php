 <?php
 header("Access-Control-Allow-Origin: http://localhost:8080" );
 header("Access-Control-Allow-Credentials: true" );
 header("Content-Type: application/json" );
 // Handle Preflight OPTIONS request
 if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Allowed methods and headers for preflight
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS" );
    header("Access-Control-Allow-Headers: Content-Type, 
X-Custom-Header");
    exit(0); // No content for OPTIONS
 }
 $response = [
    "method" => $_SERVER['REQUEST_METHOD'],
    "message" => "Hello from XAMPP PHP backend!" ,
    "timestamp" => time()
 ];
 // Read POST data if POST method
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read raw POST body
    $input = json_decode(file_get_contents('php://input'), true);
    $response['received'] = $input;
 }
 echo json_encode($response);