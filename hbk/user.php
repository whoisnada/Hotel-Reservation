<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้อง</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .navbar {
            margin-bottom: 200px;
            border-radius: 0;
        }
        .container {
            margin-top: 20px;
        }
        .btn-add {
            margin-bottom: 20px;
        }
        table {
            background-color: #fff;
        }
        th, td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้อง</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</head>
<body>
<nav class="navbar navbar-inverse">
    <div class="container-fluid" style="margin-top: 20px;">
            <div class="navbar-header">
                <a class="navbar-brand" href="books_list.php">Cxng Hxng</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="books_list.php">หน้าหลัก</a></li>
                <li><a href="books_range.php">จอง</a></li>
                <li><a href="rooms.php">ห้องพัก</a></li>
                <li><a href="roomtype.php">ประเภทห้อง</a></li>
                <li><a href="user.php">ผู้ใช้</a></li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="index.php"><span class="glyphicon glyphicon-user"></span> สมัครสมาชิก</a></li>
                <li><a href="home1.php"><span class="glyphicon glyphicon-log-in"></span> เข้าสู่ระบบ</a></li>
            </ul>
        </div>
    </nav>


<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h2>ผู้ใช้</h2>
        </div>
        <div class="col-md-6 text-right">
            <div class="input-group">
                <input type="text" class="form-control" id="myInput" placeholder="ค้นหา...">
                <span class="input-group-btn">
                    <button class="btn btn-default" type="button">ค้นหา</button>
                </span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <a href="add_user.php" class="btn btn-success btn-add" role="button">+ เพิ่มผู้ใช้</a>
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ชื่อผู้ใช้</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>แก้ไข</th>
                    <th>ลบ</th>
                </tr>
                </thead>
                <tbody id="myTable">
                <?php
                $sql = "SELECT * FROM user";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['password']; ?></td>
                        <td><a href="edit_user.php?id=<?php echo $row['user_id']; ?>" class="btn btn-warning btn-xs">แก้ไข</a></td>
                        <td><a href="del_user.php?id=<?php echo $row['user_id']; ?>" class="btn btn-danger btn-xs">ลบ</a></td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
</body>
</html>
