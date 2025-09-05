<!DOCTYPE html>
<?php require_once "connect.php"?>
<html lang="en">

<head>
    <title>Cxng hxng - Hotel Online Reservation</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Add custom styles for the login form -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('f.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #fff !important;
            text-align: center;
            width: 100%;
            margin: 0; /* เพิ่ม margin: 0 เพื่อลบ margin ที่เกิดขึ้น */
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }

        .login-form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-group button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-default">
        
    </nav>
    <div class="login-container">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h2>เข้าสู่ระบบ</h2>
            </div>
            <div class="panel-body">
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Username" required="required" />
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required="required" />
                    </div>
                    <div class="form-group">
                        <button type="submit" name="login">เข้าสู่ระบบ</button>
                    </div>
                    <div class="col-md-12">
                <br>
                <a href="add_user.php" class="btn btn-warning btn-lg btn-back">สมัครสมาชิก ?</a>
            </div>
                </form>
                <?php require_once 'login.php'?>
            </div>
        </div>
    </div>
</body>

</html>
