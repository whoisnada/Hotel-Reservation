<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=it[[0v'svryd">

    <title>ระบบจองหอพัก</title>

    </head>

        <body>

            <form action="books_form.php" method ="GET">
                <label>เข้าพักวันที่</label>
                <input type="date" name="bkin" value="<?php echo $nowdate; ?>" required />
                <input type="date" name="bkout" value="<?php echo $nowdate; ?>" required /><br />
                <button type="submit">ตกลง</button>
                <a href="books-list.php">ย้อนกลับ</a>
            </form>

        </body>

</html>