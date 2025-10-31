<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "recepten_website";

// Maak verbinding
$conn = new mysqli($servername, $username, $password, $dbname);

// Controleer verbinding
if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}

// Optioneel: stel UTF-8 in
$conn->set_charset("utf8mb4");
?>
