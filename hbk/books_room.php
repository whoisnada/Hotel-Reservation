<?php
include 'connect.php';


$sql = "SELECT * FROM books
        LEFT JOIN rooms ON books.rmid = rooms.rmid 
        LEFT JOIN roomtype ON rooms.rmtype = roomtype.rmtype 
        WHERE books.bkin = '$bkin' AND books.bktel = '$bktel' AND books.bkstatus > 0 ";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>การทำรายการ</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>

    <div class="container">
        <h2>การทำรายการ</h2>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ยกเลิก</th>
                    <th>เลขที่ห้อง</th>
                    <th>ประเภท</th>
                    <th>เข้าพัก</th>
                    <th>ออก</th>
                    <th>ราคา/คืน</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query($sql);
                while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                    ?>
                    <tr>
                        <td><button class="btn btn-danger" onclick="bookcancel('<?php echo $row['rmid']; ?>');">ยกเลิก</button></td>
                        <td><?php echo $row['rmid']; ?></td>
                        <td><?php echo $row['tpname']; ?></td>
                        <td><?php echo date_format(date_create($row['bkin']), "d/m/Y"); ?></td>
                        <td><?php echo date_format(date_create($row['bkout']), "d/m/Y"); ?></td>
                        <td align="right"><?php echo number_format($row['rmprice'], 0); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <script>
            function bookcancel(v1) {
                window.location.href = "books_form.php?bkin=<?php echo $bkin; ?>&bkout=<?php echo $bkout; ?>&bkcust=<?php echo $bkcust; ?>&bktel=<?php echo $bktel; ?>&rmid=" + v1;
            }
        </script>
    </div>
</body>

</html>
