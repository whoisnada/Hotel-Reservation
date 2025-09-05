<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จการจองห้อง</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.0/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #000000;
        }
        h2 {
            color: #343a40;
        }
        .table {
            margin-bottom: 30px;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
        }
        .thank-you {
            text-align: center;
            margin-top: 50px;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ใบเสร็จการจองห้อง</h1>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">เลขที่ห้อง</th>
                        <th scope="col">ประเภท</th>
                        <th scope="col">ชื่อผู้จอง</th>
                        <th scope="col">เบอร์โทร</th>
                        <th scope="col">วันที่เข้า</th>
                        <th scope="col">วันที่ออก</th>
                        <th scope="col">จำนวนวัน</th>
                        <th scope="col">ราคา/คืน</th>
                        <th scope="col">สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require 'config.php';
                    require 'books_config.php';

                    $stdate = (isset($_GET['stdate'])) ? $_GET['stdate'] : date("Y-m-d");
                    $endate = (isset($_GET['endate'])) ? $_GET['endate'] : date("Y-m-d");

                    if (isset($_GET['rmid'])) {
                        $rmid = $_GET['rmid'];
                        $bkin = $_GET['bkin'];
                        $bkstatus = $_GET['bkstatus'];
                        require 'books_status.php';
                    }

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
                            <td><?php echo $row['rmid']; ?></td>
                            <td><?php echo $row['tpname']; ?></td>
                            <td><?php echo $row['bkcust']; ?></td>
                            <td><?php echo $row['bktel']; ?></td>
                            <td><?php echo date_format(date_create($row['bkin']), "d/m/Y"); ?></td>
                            <td><?php echo date_format(date_create($row['bkout']), "d/m/Y"); ?></td>
                            <td><?php echo $days; ?></td>
                            <td><?php echo number_format($row['rmprice'], 0); ?></td>
                            <td><?php echo $bookstatus[$row['bkstatus']]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="summary-card">
            <h2 class="text-center">สรุปราคาของท่าน</h2>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <?php 
                            $totalPrice = 0;
                            $result->data_seek(0);
                            while ($row = $result->fetch_array()) {
                                $days = (int) date_diff(date_create($row['bkin']), date_create($row['bkout']))->format('%R%a');
                                $sumprice = $days * (int) $row['rmprice'];
                                $totalPrice += $sumprice;
                            }
                            ?>
                            <p class="mb-0">ราคารวมทั้งหมด: <span class="total"><?php echo number_format($totalPrice, 2); ?> บาท</span></p>
                            <p class="mb-0">ยอดชำระ: <span class="total"><?php echo number_format($totalPrice * 0.7, 2); ?> บาท</span> (70% ของราคารวมทั้งหมด)</p>
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="thank-you">
            <p>ขอบคุณที่ใช้บริการ</p>
        </div>
        <div class="row">
            <div class="col-md-12">
                <br>
                <a href="/hbk/books_range.php" class="btn btn-warning btn-lg btn-back">กลับ</a>
            </div>
        </div>
    </div>
</body>
</html>
