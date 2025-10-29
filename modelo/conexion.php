<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sostenibilidad_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>