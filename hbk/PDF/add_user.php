<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสมาชิก</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }

        input[type="submit"],
        .button {
            background-color: #4caf50;
            color: #fff;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-right: 10px;
            cursor: pointer;
            border-radius: 3px;
        }

        .success-message {
            color: #4caf50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>เพิ่มสมาชิก</h1>
        <form action="process_user.php" method="POST">
            <label for="name">ชื่อ</label>
            <input type="text" id="name" name="name"><br>
            <label for="username">Username</label>
            <input type="text" id="username" name="username"><br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password"><br>
            <input type="submit" value="บันทึก">
            <a href="roomtype.php" class="button">ย้อนกลับ</a>
        </form>
        <?php
            if(isset($_GET['success']) && $_GET['success'] == 'true') {
                echo '<p class="success-message">บันทึกสมาชิกเรียบร้อยแล้ว</p>';
            }
        ?>
    </div>
</body>
</html>
