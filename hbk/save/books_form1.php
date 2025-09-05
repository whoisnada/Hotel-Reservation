<?php
require 'mysql/config.php';
require 'books_config.php';
$stdate = (isset($_POST['stdate'])) ? $_POST['stdate'] : date("Y-m-d"); 
$endate = (isset($_POST['endate'])) ? $_POST['endate'] : date("Y-m-d"); 
$bkin = (isset($_GET['bkin'])) ? $_GET['bkin'] : date("Y-m-d");
$bkout = (isset($_GET['bkout'])) ? $_GET['bkout'] : date("Y-m-d");
$bkcust = (isset($_GET['bkcust'])) ? $_GET['bkcust'] : "";
$bktel = (isset($_GET['bktel'])) ? $_GET['bktel'] : "";
$q = (isset($_GET['q'])) ? $_GET['q'] : 0;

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
</head>

<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Reservation</title>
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

<div class="container">
    <form action="books_form.php" method="GET">
        <label for="bkin">Stay date:</label>
        <input type="date" id="bkin" name="bkin" value="<?php echo $bkin; ?>" readonly>
        <label for="bkout">to:</label>
        <input type="date" id="bkout" name="bkout" value="<?php echo $bkout; ?>" readonly>
        <input type="hidden" name="bkcust" value="<?php echo $bkcust; ?>">
        <input type="hidden" name="bktel" value="<?php echo $bktel; ?>">
        <select name="q" id="q">
            <option value="0">total</option>
            <?php
            $sql = "SELECT * FROM roomtype  ORDER BY rmtype ASC";
            $result = $conn->query($sql);
            while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                ?>
               <option value="<?php echo $row['rmtype']; ?>"><?php echo $row['tpname']; ?></option>

            <?php } ?>
        </select>
        <button type="submit">Search</button>
    </form>
</div>

</body>
</html>

       
    </form><br />
    <form action="books_insert.php" method="POST">
        <input type="hidden" name="bkin" value="<?php echo $bkin; ?>" />
        <input type="hidden" name="bkout" value="<?php echo $bkout; ?>" />
        <label>ผู้จอง</label>
        <input type="text" name="bkcust" value="<?php echo $bkcust; ?>" required /> <br />
        <label>โทรศัพท์</label>
        <input type="text" name="bktel" value="<?php echo $bktel; ?>" required /> <br />
        <label>เลือกห้อง</label>
        <select name="rmid" size="10" required>
            <?php
            $sql = "SELECT * FROM rooms 
                    LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype 
                    WHERE rooms.rmid NOT IN (
                        SELECT rmid FROM books 
                        WHERE bkstatus > 0 
                        AND ((bkin >= '$bkin' AND bkin < '$bkout') 
                        OR (bkin < '$bkin' AND bkout > '$bkin'))
                    ) $kw
                    LIMIT 0, 25";

            $result = $conn->query($sql);
            while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                ?>
                <option value="<?php echo $row['rmid']; ?>">
                    <?php echo $row['rmid']; ?>&nbsp;
                    <?php echo $row['tpname']; ?>&nbsp;
                    <?php echo number_format($row['rmprice'], 0); ?>
                </option>
            <?php } ?>
        </select><br />
        <button type="submit">บันทึก</button>
    </form>
    <?php require 'books_room.php'; ?><br />
    <a href="books_list.php">ย้อนกลับ</a>

    <script>
        // กำหนดค่าเริ่มต้นสำหรับ select box
        document.getElementById('q').value = "<?php echo $q; ?>";
    </script>
</body>

</html>
