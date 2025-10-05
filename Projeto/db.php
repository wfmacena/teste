<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "uni9_flix";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
