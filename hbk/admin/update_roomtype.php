<?php
include 'connect.php';

$id = $_POST['rmtype']; // Retrieve roomtype ID from hidden input field
$tpname = $_POST['tpname']; // Correct variable name
$rmtype = $_POST['rmtype'];

$sql = "UPDATE roomtype SET tpname='$tpname', rmtype='$rmtype' WHERE rmtype='$id'"; // Fix SQL query

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('แก้ไขข้อมูลเรียบร้อย');</script>";
    echo "<script>window.location='roomtype.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    echo "<script>alert('ไม่สามารถแก้ไขข้อมูลได้');</script>";
}

mysqli_close($conn);
?>
