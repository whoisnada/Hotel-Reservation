<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM user WHERE user_id='$id' "; // Added missing keyword "FROM"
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

            <form action="update_user.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>"> <!-- Add hidden input field for user ID -->
                <label for="name">ชื่อ</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $row['name']; ?>"><br>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control"
                    value="<?php echo $row['username']; ?>"><br>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                    value="<?php echo $row['password']; ?>"><br>
                <input type="submit" value="บันทึก">
                <a href="user.php" class="button">ย้อนกลับ</a>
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