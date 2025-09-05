<?php
// เชื่อมต่อกับฐานข้อมูล
require 'mysql/config.php';

// ตรวจสอบว่ามีการส่งข้อมูลผ่านเมธอด POST หรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากแบบฟอร์ม
    $bkin = $_POST['bkin'];
    $bkout = $_POST['bkout'];
    $bkcust = $_POST['bkcust'];
    $bktel = $_POST['bktel'];
    $rmid = $_POST['rmid'];

    // คำสั่ง SQL สำหรับ INSERT ข้อมูล
    $sql = "INSERT INTO books (bkin, bkout, bkcust, bktel, rmid, bkstatus) VALUES ('$bkin', '$bkout', '$bkcust', '$bktel', '$rmid', 1)";

    // ทำการ INSERT ข้อมูล
    if ($conn->query($sql) === TRUE) {
        echo "บันทึกข้อมูลเรียบร้อยแล้ว";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $conn->close();
}
?>
