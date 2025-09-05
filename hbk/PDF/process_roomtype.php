<?php 
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tpname = mysqli_real_escape_string($conn, $_POST['tpname']);
    $rmtype = mysqli_real_escape_string($conn, $_POST['rmtype']);
    
    
    $rmid = mysqli_real_escape_string($conn, $_POST['rmid']);
    $rmprice = mysqli_real_escape_string($conn,$_POST['rmprice']);
    $rmtype = mysqli_real_escape_string($conn, $_POST['rmtype']);

    $sql = "INSERT INTO roomtype (tpname,rmtype) VALUES ('$tpname', '$rmtype')";
    $sql = "INSERT INTO rooms (rmid,rmprice,rmtype) VALUES ('$rmid', '$rmprice',$rmtype)";
    if (mysqli_query($conn, $sql)) {
        header("Location: rooms.php?success=true");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>
