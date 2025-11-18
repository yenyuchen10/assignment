<?php
$servername = "localhost:3307";
$dbname = "practice";
$dbUsername = "root";
$dbPassword = "";
$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $dbname);
?>

<?php
$host = "localhost";
$user = "root"; 
$pass = "";         
$dbname = "practice";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("資料庫連線失敗：" . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>