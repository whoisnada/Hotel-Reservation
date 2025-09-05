<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM roomtype WHERE rmtype='$id' "; // Added missing keyword "FROM"
$result = mysqli_query($conn, $sql);

// Check if the query was successful and if a user with the given ID exists
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_array($result);
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>แก้ไขสมาชิก</title>
        <!-- Add your CSS and JavaScript links here -->
    </head>

    <body>
        <div class="container">
            <h1>แก้ไขสมาชิก</h1>
            <div class="h4 text-center alert-success mb-4 mt-4" role="alert">แก้ไขสมาชิก</div>

            <form action="update_roomtype.php" method="POST">
            <label for="rmtype">ชั้น</label>
            <input type="text" id="rmtype" name="rmtype"class="form-control" value="<?php echo $row['rmtype']; ?>"><br>
            <label for="tpname">ประเภทห้อง</label>
            <input type="text" id="tpname" name="tpname"class="form-control" value="<?php echo $row['tpname']; ?>"><br>
            
            <input type="submit" value="บันทึก">
            <a href="roomtype.php" class="button">ย้อนกลับ</a>
        </form>

        </div>
    </body>

    </html>

    <?php
} else {
    // If no user with the given ID is found, display an error message
    echo "<p>No user found with ID: $id</p>";
}
?>