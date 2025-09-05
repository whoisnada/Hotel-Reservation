<?php
require 'mysql/config.php';

$bkin = (isset ($_GET['bkin'])) ? $_GET['bkin'] : date("Y-m-d");
$bkout = (isset ($_GET['bkout'])) ? $_GET['bkout'] : date("Y-m-d");
$bkcust = (isset($_GET['bkcust'])) ? $_GET['bkcust'] : "";
$bktel = (isset($_GET['bktel'])) ? $_GET['bktel'] : "";
$q = (isset($_GET['q'])) ? $_GET['q'] : 0;
$days = (int) date_diff(date_create($bkin), date_create($bkout))->format('%R%a');

if ($days < 1) {
    echo "<script>window.location.replace('books_range.php');</script>";
}

if (isset($_GET['rmid'])) {
    $rmid = $_GET['rmid'];
    $bkstatus = 0;
    require 'books_status.php';
}

if ($q > 0) {
    $kw = "AND roomtype.rmtype='$q'";
} else {
    $kw = "";
}
?>

<!-- Navbar -->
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

            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="index.php"><span class="glyphicon glyphicon-user"></span> สมัครสมาชิก</a></li>
                <li><a href="home1.php"><span class="glyphicon glyphicon-log-in"></span> เข้าสู่ระบบ</a></li>
            </ul>
        </div>
    </nav>
    <br>
    <style>
        .form-container,
        .room-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 40px;
        }

        .form-title {
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .btn-submit,
        .btn-back {
            width: 100%;
            font-weight: bold;
        }

        .room-card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .room-card-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .room-card-price {
            font-size: 19px;
            color: #007bff;
        }

        .room-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }
    </style>
    </head>

    <body>



        <!-- Content -->
        <div class="container">
            <div class="row">
                <!-- ส่วนการค้นหา -->
                <div class="col-md-6">
                    <div class="form-container">
                        <div class="form-title">ค้นหาห้องพัก</div>
                        <!-- แก้ไขการใช้งานวันที่ให้เหมือนกับเว็บ -->
                        <form action="books_form.php" method="GET">
                            <div class="form-group">
                                <label for="bkin">วันที่เช็คอิน:</label>
                                <input type="date" name="bkin" value="<?php echo $bkin; ?>" class="form-control"
                                    readonly />
                            </div>
                            <div class="form-group">
                                <label for="bkout">ถึง:</label>
                                <input type="date" name="bkout" value="<?php echo $bkout; ?>" class="form-control"
                                    readonly />
                            </div>
                            <input type="hidden" name="bkcust" value="<?php echo $bkcust; ?>" />
                            <input type="hidden" name="bktel" value="<?php echo $bktel; ?>" />
                            <div class="form-group">
                                <label for="q">เลือกประเภทห้อง:</label>
                                <select name="q" id="q" class="form-control">
                                    <option value="0">ทั้งหมด</option>
                                    <!-- วนลูปแสดงตัวเลือกประเภทห้อง -->
                                    <?php
                                    $sql = "SELECT * FROM roomtype ORDER BY rmtype ASC";
                                    $result = $conn->query($sql);
                                    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                                        ?>
                                        <option value="<?php echo $row['rmtype']; ?>">
                                            <?php echo $row['tpname']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-submit">ค้นหา</button>
                        </form>
                    </div>
                </div>
                <!-- ส่วนการจอง -->
                <div class="col-md-6">
                    <div class="form-container">
                        <div class="form-title">จองห้องพัก</div>
                        <form action="books_insert.php" method="POST">
                            <input type="hidden" name="bkin" value="<?php echo $bkin; ?>" />
                            <input type="hidden" name="bkout" value="<?php echo $bkout; ?>" />
                            <div class="form-group">
                                <label for="bkcust">ชื่อผู้จอง:</label>
                                <input type="text" name="bkcust" value="<?php echo $bkcust; ?>" class="form-control"
                                    required />
                            </div>
                            <div class="form-group">
                                <label for="bktel">เบอร์โทร:</label>
                                <input type="text" name="bktel" value="<?php echo $bktel; ?>" class="form-control"
                                    required />
                            </div>
                            <div class="form-group">
                                <label for="rmid">เลือกห้อง:</label>
                                <select name="rmid" id="rmid" class="form-control" required>
                                    <!-- วนลูปแสดงตัวเลือกห้องที่ว่าง -->

                                    <?php
                                    $sql = "SELECT * FROM rooms LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype 
            WHERE rmid NOT IN (
                SELECT rmid FROM books 
                WHERE bkstatus > 0 
                AND ((bkin >= '$bkin' AND bkin < '$bkout') OR (bkin < '$bkin' AND bkout > '$bkin'))
            )" . $kw;
                                    $result = $conn->query($sql);
                                    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                                        ?>
                                        <option value="<?php echo $row['rmid']; ?>">
                                            <?php echo $row['rmid'] . ' - ' . $row['tpname'] . ' - ' . number_format($row['rmprice'], 0); ?>
                                            บาท/คืน
                                        </option>
                                    <?php } ?>
                                </select>

                            </div>

                            <button type="submit" class="btn btn-success btn-lg btn-submit">บันทึก</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- ส่วนการแสดงผลห้องที่ว่าง -->
            <div class="row">
                <?php
                $sql = "SELECT * FROM rooms LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype 
                WHERE rmid NOT IN (
                    SELECT rmid FROM books 
                    WHERE bkstatus > 0 
                    AND ((bkin >= '$bkin' AND bkin < '$bkout') OR (bkin < '$bkin' AND bkout > '$bkin'))
                )" . $kw;
                $result = $conn->query($sql);
                while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                    ?>
                    <div class="col-md-4">
                        <div class="room-card">
                            <div class="room-card-title">
                                <?php echo $row['tpname']; ?>
                            </div>
                            <div class="room-card-title">
                                <?php echo $row['rmid']; ?>
                            </div>
                            <img src="<?php echo $row['photo']; ?>" alt="<?php echo $row['tpname']; ?>" class="room-img">
                            <div>ราคา: <span class="room-card-price">
                                    <?php echo number_format($row['rmprice'], 0); ?>
                                </span> บาท/คืน</div>
                            <!-- เพิ่มปุ่มหรือลิงก์สำหรับการดูรายละเอียด -->

                        </div>

                    </div>

                <?php } ?>
            </div>
            <!-- ส่วนลิงก์ -->
            <div class="row">
                <div class="col-md-12">
                   <a href="books_list.php" class="btn btn-success btn-lg btn-submit">บันทึก</a>
                    <br>
                    <?php require 'books_room.php'; ?><br />
                    <a href="books_range.php" class="btn btn-warning btn-lg btn-back">กลับ</a>
                </div>
            </div>
        </div>

    </body>

</html>
