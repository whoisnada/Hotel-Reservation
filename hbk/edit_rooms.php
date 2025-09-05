<?php
include 'connect.php';


$id = $_GET['id'];

// Query to select roomtype
$sql = "SELECT * FROM roomtype WHERE rmtype='$id'";
$result_roomtype = mysqli_query($conn, $sql);

// Check if the query was successful and if a roomtype with the given ID exists
if ($result_roomtype && mysqli_num_rows($result_roomtype) > 0) {
    $row_roomtype = mysqli_fetch_array($result_roomtype);

    // Query to select room
    $sql = "SELECT * FROM rooms WHERE rmtype='$id'";
    $result_rooms = mysqli_query($conn, $sql);

    // Check if the query was successful and if a room with the given ID exists
    if ($result_rooms && mysqli_num_rows($result_rooms) > 0) {
        $row_rooms = mysqli_fetch_array($result_rooms);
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

                <form action="update_rooms.php" method="POST">
                    <label for="rmid">เลขห้อง</label>
                    <input type="text" id="rmid" name="rmid" class="form-control" value="<?php echo $row_rooms['rmid']; ?>"><br>

                    <label for="rmtype">ชั้น</label>
                    <input type="text" id="rmtype" name="rmtype" class="form-control"
                        value="<?php echo $row_rooms['rmtype']; ?>"><br>

                    <label for="tpname">ประเภทห้อง</label>
                    <input type="text" id="tpname" name="tpname" class="form-control"
                        value="<?php echo $row_roomtype['tpname']; ?>"><br>

                    <label for="rmprice">ราคา</label>
                    <input type="text" id="rmprice" name="rmprice" class="form-control"
                        value="<?php echo $row_rooms['rmprice']; ?>"><br>

                    <!-- Corrected form action to update_rooms.php -->
                    <input type="submit" value="บันทึก">
                    <a href="rooms.php" role="button">ย้อนกลับ</a>
                </form>
            </div>
        </body>

        </html>
        <?php
    } else {
        // If no room with the given ID is found, display an error message
        echo "<p>No rooms found with ID: $id</p>";
    }
} else {
    // If no roomtype with the given ID is found, display an error message
    echo "<p>No roomtype found with ID: $id</p>";
}
?>