<?php
include 'connect.php';

// For updating rooms
$id = $_POST['rmid'];
$rmprice = $_POST['rmprice'];
$photo = $_POST['photo'];
$rmtype = $_POST['rmtype'];

$sql = "UPDATE rooms SET rmprice='$rmprice', photo='$photo', rmtype='$rmtype' WHERE rmid='$id'"; // Fixed SQL query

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

// For updating roomtype
$id = $_POST['rmtype']; // Retrieve roomtype ID from hidden input field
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
