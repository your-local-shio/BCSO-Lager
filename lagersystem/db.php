<?php
$host = "localhost"; 
$user = "USER453672_18"; 
$pass = "vJEcbWfCnV4tTkh"; 
$dbname = "db_453672_1";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Datenbankfehler: " . $conn->connect_error);
}
?>
