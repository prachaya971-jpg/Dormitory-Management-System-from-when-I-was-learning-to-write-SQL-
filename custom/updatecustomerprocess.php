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
    $new_id = $_POST['Customer_ID'];       
    $CustumeName = $_POST['CustumeName'];
    $lastName = $_POST['lastName'];
    $Phone_number = $_POST['Phone_number'];
    $Room_mumber = $_POST['roomNumber'];

    // ตรวจสอบว่า Room_mumber นี้มีอยู่แล้วในฐานข้อมูลหรือไม่
    $check_query = "SELECT * FROM customerinformation WHERE Room_mumber = '$Room_mumber' AND Customer_ID != '$original_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('เลขห้องนี้มีผู้ใช้แล้ว กรุณากรอกเลขห้องใหม่'); window.history.back();</script>";
    } else {
        // เริ่มต้นการทำธุรกรรม (Transaction)
        $conn->begin_transaction();

        try {
            // อัปเดตข้อมูลในตาราง customerinformation
            $query = "UPDATE customerinformation 
                      SET Customer_ID='$new_id', CustumeName='$CustumeName', lastName='$lastName', Phone_number='$Phone_number', Room_mumber='$Room_mumber' 
                      WHERE Customer_ID='$original_id'";
            $conn->query($query);

            // อัปเดตข้อมูลในตาราง rental_information
            $rental_update_query = "UPDATE rental_information 
                                    SET room_number='$Room_mumber' 
                                    WHERE customer_id='$original_id'";
            $conn->query($rental_update_query);

            // ยืนยันการเปลี่ยนแปลง (Commit)
            $conn->commit();
            echo "<script>alert('เเก้ไขข้อมูลสำเร็จ.'); window.location.href='Customer%20information.php';</script>";
        } catch (Exception $e) {
            // ยกเลิกการเปลี่ยนแปลงทั้งหมด (Rollback)
            $conn->rollback();
            echo "<script>alert('Error updating information: " . $e->getMessage() . "'); window.history.back();</script>";
        }
    }
}

$conn->close();
?>
