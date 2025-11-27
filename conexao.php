<?php
$servname = "localhost";
$username = "root"; // ou seu usuario do MySQL
$password = ""; // senha do MySQL
$dbname = "skinmatch"; // nome do banco

$conn = new mysqli($servname, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}


?>