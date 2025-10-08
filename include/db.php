<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = '127.0.0.1';
$port = 8889; // Sem aspas para números
$user = 'root';
$password = 'root';
$database = 'escola_musica';

try {
    $conn = new mysqli($host, $user, $password, $database, $port);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    header('Content-Type: application/json');
http_response_code(500);
die(json_encode([
    'success' => false,
    'message' => 'Database connection error. Please try again later.'
]));
}
?>
