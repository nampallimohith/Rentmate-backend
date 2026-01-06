<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "rentmate_official";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => false, "message" => "Connection failed"]));
}
?>
