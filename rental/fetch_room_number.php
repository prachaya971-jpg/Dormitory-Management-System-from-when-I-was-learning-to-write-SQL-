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

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
    
    // Query to get the room number for the selected customer
    $query = "SELECT Room_mumber FROM customerinformation WHERE Customer_ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $customer_id);
    $stmt->execute();
    $stmt->store_result();
    
    // Fetch the result
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($room_number);
        $stmt->fetch();
        echo $room_number; // Return the room number
    } else {
        echo "ไม่พบข้อมูลห้อง"; // Return a message if no data is found
    }
    
    $stmt->close();
}

$conn->close();
?>

