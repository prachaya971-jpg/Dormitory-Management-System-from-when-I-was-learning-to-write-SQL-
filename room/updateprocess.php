<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original_id = $_POST['original_id'];  
    $new_id = $_POST['roomNumber'];       
    $pi = $_POST['Room_price'];
    $type = $_POST['Ty'];

   // ตรวจสอบว่า Room_mumber นี้มีอยู่แล้วในฐานข้อมูลหรือไม่
   $check_query = "SELECT * FROM `room information` WHERE Room_mumber = '$new_id'";
   $check_result = mysqli_query($conn, $check_query);

   if (mysqli_num_rows($check_result) > 0 && $original_id != $new_id) {
       // ถ้าพบว่ามีเลขห้องซ้ำ
       echo "<script>alert('เลขห้องนี้มีผู้ใช้แล้ว กรุณากรอกเลขห้องใหม่'); window.history.back();</script>";
   } else {
       // ถ้าไม่ซ้ำ ให้ทำการอัปเดตข้อมูลตามปกติ
       $query = "UPDATE `room information` 
                 SET Room_mumber='$new_id', Room_price='$pi', Type_code='$type'
                 WHERE Room_mumber='$original_id'";
       
       if (mysqli_query($conn, $query)) {
           echo "<script>alert('เเก้ไขข้อมูลสำเร็จ.'); window.location.href='room%20information.php';</script>";
       } else {
           echo "Error updating record: " . mysqli_error($conn);
       }
   }
}

mysqli_close($conn);
?>
