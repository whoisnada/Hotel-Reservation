<!DOCTYPE html>
<?php $nwdate=date("T-m-d");?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้อง</title>
</head>
<body>
    <form accept="books_form.php" method="GET">
        <label>เข้าพักวันที่</label>
        <input type="date" name="bkin" value="<?php echo $nowdate; ?>"require />
        <label>ถึง</label>
        <input type="date" name="bkout" value="<?php echo $nowdate; ?>"require />
       <button type="submit">ตกลง</button>
       <a href="books_list.php">ย้อนกลับ</a>


    </form>
</body>
</html>