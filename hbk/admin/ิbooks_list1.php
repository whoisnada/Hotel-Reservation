<!DOCTYPE html>
<?php
require 'mysql/config.php';
require 'books_config.php';
$stdate = (isset($_GET['stdate'])) ? $_GET['stdate'] : date("Y-m-d"); // แก้ไขการตั้งค่า default ของวันที่เริ่มต้น
$endate = (isset($_GET['endate'])) ? $_GET['endate'] : date("Y-m-d"); // แก้ไขการตั้งค่า default ของวันที่สิ้นสุด
if (isset($_GET['rmid'])) {
    $rmid = $_GET['rmid'];
    $bkin = $_GET['bkin'];
    
    $bkstatus = $_GET['bkstatus'];
    require 'books_status.php';
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้อง</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <script>
        function checkInImmediately(rmid, bkin, bkout) {
            $.ajax({
                url: 'books_insert.php',
                type: 'POST',
                data: {
                    rmid: rmid,
                    bkin: bkin,
                    bkout: bkout,
                    bkstatus: 2 // เข้าพัก
                },
                success: function(response) {
                    // เมื่อบันทึกสำเร็จ รีโหลดหน้าเพื่อปรับปรุงข้อมูล
                    location.reload();
                },
                error: function(xhr, status, error) {
                    // จัดการข้อผิดพลาดที่เกิดขึ้น
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
</head>
<body>
<!-- เนื้อหาของเว็บไซต์ -->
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
  <br>
<div class="container">
    <form action="books_list.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <label>เข้าพักวันที่</label>
                <input type="date" name="stdate" value="<?php echo $stdate; ?>" class="form-control" required />
            </div>
            <div class="col-md-4">
                <label>ถึง</label>
                <input type="date" name="endate" value="<?php echo $endate; ?>" class="form-control" required />
            </div>
            <div class="col-md-4">
                <br />
                <button type="submit" class="btn btn-primary">ค้นหา</button>
                <a href="books_list.php" class="btn btn-warning">วันนี้</a>
                <a href="books_range.php" class="btn btn-warning">ทำรายการจอง</a>
            </div>
        </div>
    </form>
</div>

<div class="container">
  <h2>การทำรายการ</h2>
          
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>จัดการ</th>
        <th>เลขที่ห้อง</th>
        <th>ประเภท</th>
        <th>ชื่อผู้จอง</th>
        <th>เบอร์โทร</th>
        <th>วันเข้า</th>
        <th>วันออก</th>
        <th>จำนวนวัน</th>
        <th>ราคา/คืน</th>
        <th>สถานะ</th>
      </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM books
            LEFT JOIN rooms ON books.rmid = rooms.rmid
            LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype
            WHERE books.bkin BETWEEN '$stdate' AND '$endate' AND books.bkstatus > 0
            ORDER BY books.bkin ASC, books.bkcust ASC, books.rmid ASC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_array()) {
            $days = (int) date_diff(date_create($row['bkin']), date_create($row['bkout']))->format('%R%a');
            $sumprice = $days * (int) $row['rmprice'];
        ?>
        <tr>
            <td>
                <a href="javascript:bookstatus('<?php echo $row['rmid']; ?>','<?php echo $row['bkin']; ?>','0')" class="btn btn-danger btn-xs">Checkout</a>
                <?php if($row['bkstatus']==1){?>
                <a href="javascript:bookstatus('<?php echo $row['rmid']; ?>','<?php echo $row['bkin']; ?>','2')" class="btn btn-success btn-xs">เข้าพัก</a>
                <?php }?>
            </td>
            <td><?php echo $row['rmid']; ?></td>
            <td><?php echo $row['tpname']; ?></td>
            <td><?php echo $row['bkcust']; ?></td>
            <td><?php echo $row['bktel']; ?></td>
            <td><?php echo date_format(date_create($row['bkin']), "d/m/y"); ?></td>
            <td><?php echo date_format(date_create($row['bkout']), "d/m/y"); ?></td>
            <td align="right"><?php echo $days; ?></td>
            <td align="right"><?php echo number_format($sumprice, 0); ?></td>
            <td><?php echo $bookstatus[$row['bkstatus']]; ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="10"><a href="books_form.php" class="btn btn-success">+ เพิ่มห้อง</a></td>
        </tr>
    </tbody>
  </table>
  <script>
    var vurl = "books_list.php?stdate=<?php echo $stdate; ?>&endate=<?php echo $endate; ?>";
    function bookstatus(v1, v2, v3) {
        var v4 = vurl += "&rmid=" + v1 + "&bkin=" + v2 + "&bkstatus=" + v3;
        window.location.replace(v4);
    }
  </script>
</div>

</body>
</html>

</body>
</html>
