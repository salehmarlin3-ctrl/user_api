<?php
$host = "localhost";
$user = "root"; // default Laragon/XAMPP
$pass = "";
$dbname = "crud_api";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["message" => "Koneksi gagal: " . $conn->connect_error]));
}
?>
