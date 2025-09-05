<?php
require 'mysql/config.php';

$bkin = (isset ($_GET['bkin'])) ? $_GET['bkin'] : date("Y-m-d");
$bkout = (isset ($_GET['bkout'])) ? $_GET['bkout'] : date("Y-m-d");
$bkcust = (isset ($_GET['bkcust'])) ? $_GET['bkcust'] : "";
$bktel = (isset ($_GET['bktel'])) ? $_GET['bktel'] : "";
$q = (int) (isset ($_GET['q'])) ? $_GET['q'] : 0;
$days = (int) date_diff(date_create($bkin), date_create($bkout))->format('%R%a');


if ($days < 1) {
    echo "<script>window.location.replace('books_range.php');</script>";
}

if (isset ($_GET['rmid'])) {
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
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }

        label {
            margin-right: 10px;
        }

        input[type="date"] {
            margin-right: 10px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        select {
            margin-right: 10px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button[type="submit"] {
            padding: 8px 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="books_list.php">Cxng Hxng</a>
            </div>
            <ul class="nav navbar-nav">
      <li><a href="books_list.php">Home</a></li>
      <li><a href="books_range.php">การจอง</a></li>
      <li><a href="books_range.php">ห้องพัก</a></li>
      <li><a href="books_range.php">ประเภทห้อง</a></li>
      <li><a href="books_range.php">ผู้ใช้</a></li>
    </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="index.php"><span class="glyphicon glyphicon-user"></span> สมัครสมาชิก</a></li>
                <li><a href="home1.php"><span class="glyphicon glyphicon-log-in"></span> เข้าสู่ระบบ</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">

        <form action="books_form.php" method="GET">
            <label for="bkin">วันที่เช็คอิน:</label>
            <input type="date" name="bkin" value="<?php echo $bkin; ?>" readonly />
            <label for="bkout">ถึง:</label>
            <input type="date" name="bkout" value="<?php echo $bkout; ?>" readonly /><br />
            <input type="hidden" name="bkcust" value="<?php echo $bkcust; ?>" />
            <input type="hidden" name="bktel" value="<?php echo $bktel; ?>" />
            <select name="q" id="q">
                <option value="0">ทั้งหมด</option>
                <?php
                $sql = "SELECT * FROM roomtype  ORDER BY rmtype ASC";
                $result = $conn->query($sql);
                while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                    ?>
                    <option value="<?php echo $row['rmtype']; ?>">
                        <?php echo $row['tpname']; ?>
                    </option>
                <?php } ?>
            </select>
            <button type="submit">ค้นหา</button>
        </form>
        <br />

        <form action="books_insert.php" method="POST">
            <input type="hidden" name="bkin" value="<?php echo $bkin; ?>" />
            <input type="hidden" name="bkout" value="<?php echo $bkout; ?>" />
            <label>ชื่อผู้จอง : </label>
            <input type="text" name="bkcust" value="<?php echo $bkcust; ?>" required /><br />
            <label>เบอร์โทร : </label>
            <input type="text" name="bktel" value="<?php echo $bktel; ?>" required /><br />
            <label>เลือกห้อง : </label>
            <br />
            <select name="rmid" >


                <?php
               $sql = "SELECT * FROM rooms LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype 
               WHERE rmid NOT IN (
                   SELECT rmid FROM books 
                   WHERE bkstatus > 0 
                   AND ((bkin >= '$bkin' AND bkin < '$bkout') OR (bkin < '$bkin' AND bkout > '$bkin'))
               )" . $kw;
       $result = $conn->query($sql);
       while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
           // โค้ดที่ต้องการทำงาน
       
       
                    ?>

                    <option value="<?php echo $row['rmid']; ?>">
                        <?php echo $row['rmid']; ?>&nbsp;
                        <?php echo $row['tpname']; ?>&nbsp;
                        <?php echo number_format($row['rmprice'], 0); ?>
                    </option>
                <?php } ?>

            </select>
            <form action="books_insert.php" method="POST">


                <button type="submit">บันทึก</button>
            </form>
           

        
        </form>
        <?php require 'books_room.php'; ?><br />
        <a href="books_list.php">กลับ</a>
        <script>
            document.getElementById('q').value = "<?php echo $q; ?>";
        </script>
    </div>
</body>

</html>