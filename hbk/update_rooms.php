<?php
include 'connect.php';

$id = $_POST['rmid'];
$rmprice = $_POST['rmprice'];
$rmid = $_POST['rmid'];

$sql = "UPDATE rooms SET rmid='$rmid', rmprice='$rmprice' WHERE rmid='$id'"; // Fix SQL query

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('แก้ไขข้อมูลเรียบร้อย');</script>";
    echo "<script>window.location='rooms.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    echo "<script>alert('ไม่สามารถแก้ไขข้อมูลได้');</script>";
}

mysqli_close($conn);
?>

<?php
include 'connect.php';

$id = $_POST['rmtype']; // Retrieve user ID from hidden input field
$tpname = $_POST['tpname']; // Correct variable name



$sql = "UPDATE roomtype SET tpname='$tpname' WHERE rmtype='$id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('แก้ไขข้อมูลเรียบร้อย');</script>";
    echo "<script>window.location='rooms.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    echo "<script>alert('ไม่สามารถแก้ไขข้อมูลได้');</script>";
}

mysqli_close($conn);
?>

