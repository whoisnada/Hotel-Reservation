<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "roombook";

// Create connection
$conn = mysqli_connect($servername, $username, $password,$dbname);
mysqli_set_charset($conn, "utf8");
// Check connection
if (!$conn) {
  echo "Fail to connect MySQL:(".$conn->connect_errno.")".$conn->connect_error;
}
// Set SQL mode
$sql_mode = "STRICT_ALL_TABLES"; // ระบุ SQL mode ที่ต้องการตั้งค่า
$conn->query("SET sql_mode='$sql_mode'");
?>
