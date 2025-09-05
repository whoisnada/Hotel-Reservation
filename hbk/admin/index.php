<!DOCTYPE html>
<?php require_once "connect.php"?>
<html lang="en">

<head>
    <title>Hotel Online Reservation</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css " />
    <link rel="stylesheet" type="text/css" href="../css/style.css" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Roboto', sans-serif;
        }

        .panel-danger {
            border-color: #dc3545;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .panel-danger>.panel-heading {
            background-color: #dc3545;
            color: white;
        }

        .navbar-default {
            background-color: #343a40;
            border-color: #343a40;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar-default .navbar-brand {
            color: #ffffff;
            font-weight: bold;
            font-size: 28px;
        }

        .form-control.btn.btn-primary {
            background-color: #dc3545;
            border-color: #dc3545;
            transition: all 0.3s ease;
        }

        .form-control.btn.btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
            transform: translateY(-2px);
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand">Cxng hxng</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="panel panel-danger">
                    <div class="panel-heading">
                        <h4 class="text-center">เข้าสู่ระบบ</h4>
                    </div>
                    <div class="panel-body">
                        <form method="POST">
                            <div class="form-group">
                                <input type="text" name="username" class="form-control" placeholder="Username" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="password" name="password" class="form-control" placeholder="Password" required="required" />
                            </div>
                            <div class="form-group">
                                <button name="login" class="form-control btn btn-primary">Login</button>
                            </div>
                        </form>
                        <?php require_once 'login.php'?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.js"></script>
</body>

</html>
