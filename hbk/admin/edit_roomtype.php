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
        <title>แก้ไขประเภทห้อง</title>
        <!-- Add Bootstrap CSS link -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <!-- Add custom CSS for styling -->
        <style>
            body {
                background-color: #f8f9fa;
            }
            .container {
                max-width: 500px;
                margin: 0 auto;
                padding: 40px 20px;
                border-radius: 8px;
                background-color: #fff;
                box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            }
            .form-group {
                margin-bottom: 20px;
            }
            label {
                font-weight: bold;
            }
            .btn-submit {
                background-color: #007bff;
                border: none;
            }
            .btn-submit:hover {
                background-color: #0056b3;
            }
            .btn-back {
                background-color: #6c757d;
                border: none;
            }
            .btn-back:hover {
                background-color: #5a6268;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h1 class="text-center mb-4">แก้ไขประเภทห้อง</h1>

            <form action="update_roomtype.php" method="POST">
                <div class="form-group">
                    <label for="rmtype">ชั้น</label>
                    <input type="text" id="rmtype" name="rmtype" class="form-control" value="<?php echo $row['rmtype']; ?>">
                </div>
                <div class="form-group">
                    <label for="tpname">ประเภทห้อง</label>
                    <input type="text" id="tpname" name="tpname" class="form-control" value="<?php echo $row['tpname']; ?>">
                </div>
                <button type="submit" class="btn btn-submit mr-2">บันทึก</button>
                <a href="roomtype.php" class="btn btn-back">ย้อนกลับ</a>
            </form>

        </div>

        <!-- Add Bootstrap JS link (optional, if needed) -->
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>

    </html>

    <?php
} else {
    // If no room type with the given ID is found, display an error message
    echo "<p>No room type found with ID: $id</p>";
}
?>
