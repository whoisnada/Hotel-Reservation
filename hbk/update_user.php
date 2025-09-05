<?php
include 'connect.php';

$id = $_POST['id']; // Retrieve user ID from hidden input field
$name = $_POST['name']; // Correct variable name
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "UPDATE user SET name='$name', username='$username', password='$password' WHERE user_id='$id'"; // Fix SQL query

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('แก้ไขข้อมูลเรียบร้อย');</script>";
    echo "<script>window.location='user.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    echo "<script>alert('ไม่สามารถแก้ไขข้อมูลได้');</script>";
}

mysqli_close($conn);
?>
