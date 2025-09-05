<!DOCTYPE html>
<?php $nowdate=date("Y-m-d");?>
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
        <div class="col-md-6 col-md-offset-3">
            <h2 class="text-center">ระบบจองห้อง</h2>
            <form action="books_form.php" method="GET">
                <div class="form-group">
                    <label>เข้าพักวันที่</label>
                    <input type="date" name="bkin" class="form-control" value="<?php echo $nowdate; ?>" required />
                </div>
                <div class="form-group">
                    <label>ถึง</label>
                    <input type="date" name="bkout" class="form-control" value="<?php echo $nowdate; ?>" required />
                </div>
                <button type="submit" class="btn btn-primary">ตกลง</button>
                <a href="books_list.php" class="btn btn-danger">ย้อนกลับ</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
