<?php
$host = "localhost";    
$user = "root";          
$pass = "";              
$db   = "visitors_log_db"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
