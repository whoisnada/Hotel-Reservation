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
    <style>
        body {
            background-image: url('q.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 48%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        button:hover, .btn-danger:hover {
            background-color: #0056b3;
        }

        .col-md-6 {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

<br>
<br>
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <h2>ระบบจองห้อง</h2>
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
                <a href="index.php" class="btn btn-danger">ย้อนกลับ</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
