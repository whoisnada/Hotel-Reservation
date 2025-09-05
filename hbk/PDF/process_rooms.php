<?php 
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tpname = mysqli_real_escape_string($conn, $_POST['tpname']);
    $rmtype = mysqli_real_escape_string($conn, $_POST['rmtype']);
    
    
  

    $sql = "INSERT INTO roomtype (tpname,rmtype) VALUES ('$tpname', '$rmtype')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: roomtype.php?success=true");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>
