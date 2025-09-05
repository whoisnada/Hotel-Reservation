0<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มประเภทห้อง</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #343a40;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            width: 80%;
            margin: 0 auto;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #495057;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            box-sizing: border-box;
        }

        input[type="submit"],
        a.button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-right: 10px;
            cursor: pointer;
            border-radius: 3px;
        }

        a.button:hover {
            background-color: #0056b3;
        }

        p.success-message {
            color: green;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>เพิ่มประเภทห้อง</h1>
        <form action="process_rooms.php" method="POST">
            <label for="rmtype">ชั้น</label> 
            <input type="text" id="rmtype" name="rmtype"><br>

            <label for="tpname">ประเภทห้อง</label>
            <input type="text" id="tpname" name="tpname"><br>
            
            <input type="submit" value="บันทึก">
            <a href="roomtype.php" class="button">ย้อนกลับ</a>
        </form>
        <?php
            if(isset($_GET['success']) && $_GET['success'] == 'true') {
                echo '<p class="success-message">บันทึกประเภทห้องเรียบร้อยแล้ว</p>';
            }
        ?>
    </div>
</body>
</html>
