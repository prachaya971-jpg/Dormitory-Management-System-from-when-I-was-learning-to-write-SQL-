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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        .form-signin {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: auto;
        }
        h1 {
            color: #333333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333333;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #cccccc;
            border-radius: 5px;
        }
        .form-group button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
        }
        .form-group button.cancel {
            background-color: #f44336;
        }
        .form-groupp {
            margin-bottom: 15px;
        }
        .form-groupp label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333333;
        }
        .form-groupp input,
        .form-groupp select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-groupp select {
            /* Custom styling for the select element */
            background-color: #ffffff;
            appearance: none;
            /* Remove default arrow */
            background-image: linear-gradient(45deg, transparent 50%, #aaa 50%),
                              linear-gradient(135deg, #aaa 50%, transparent 50%);
            background-position: calc(100% - 30px) center, calc(100% - 25px) center;
            background-repeat: no-repeat;
            background-size: 10px 10px, 10px 10px;
        }
        .form-groupp button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }
        .form-groupp button.submit {
            background-color: #4CAF50; /* Green */
            color: white;
        }
        .form-groupp button.submit:hover {
            background-color: #45a049; /* Darker green */
        }
        .form-groupp button.cancel {
            background-color: #f44336; /* Red */
            color: white;
        }
        .form-groupp button.cancel:hover {
            background-color: #e53935; /* Darker red */
        }
        /* Optional: Custom dropdown arrow */
        .form-groupp select::-ms-expand {
            display: none;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
     
        .form-group select, .form-group input {
            border-radius: 4px;
            padding: 8px;
            width: 100%;
            margin-top: 5px;
        }
        .cancel:hover, button[type="submit"]:hover {
            cursor: pointer;
        }
    </style>
</head>
<body>
<main class="form-signin">
    <h1>เพิ่มข้อมูลห้อง</h1>
    <form action="addprocess.php" method="POST">
    <div class="form-group">
    <label for="roomid">หมายเลขห้อง:</label>
    <select id="roomid" name="roomid" required>
        <option value="">กรุณาเลือกหมายเลขห้อง</option>
        <?php
        // Fetch existing room numbers from the database
        $query = "SELECT Room_mumber FROM `room information`";
        $result = $conn->query($query);

        $existing_rooms = [];
        while ($row = $result->fetch_assoc()) {
            $existing_rooms[] = $row['Room_mumber'];
        }

        // Generate dropdown options from 100 to 500
        for ($i = 101; $i <= 105; $i++) {
            if (!in_array($i, $existing_rooms)) {
                echo "<option value='$i'>$i</option>";
            }
        }
        for ($i = 201; $i <= 205; $i++) {
            if (!in_array($i, $existing_rooms)) {
                echo "<option value='$i'>$i</option>";
            }
        }
        for ($i = 301; $i <= 305; $i++) {
            if (!in_array($i, $existing_rooms)) {
                echo "<option value='$i'>$i</option>";
            }
        }
        for ($i = 401; $i <= 405; $i++) {
            if (!in_array($i, $existing_rooms)) {
                echo "<option value='$i'>$i</option>";
            }
        }
        
        ?>
    </select>
</div>

        <div class="form-groupp">
    <label for="type">รหัสประเภท:</label>
    <select id="type" name="type" required onchange="updatePrice()">
        <option value="">กรุณาเลือกประเภท</option>
        <option value="แอร์">แอร์</option>
        <option value="พัดลม">พัดลม</option>
    </select>
</div>

<div class="form-group">
    <label for="price">ราคาห้อง:</label>
    <input type="text" id="price" name="price" required readonly>
</div>

        <div class="form-group">
            <button type="submit" class="submit">เพิ่มข้อมูล</button>
            <button type="button" class="cancel" onclick="window.location.href='room information.php'">ยกเลิก</button>
        </div>
    </form>
</main>
<script>
    function updatePrice() {
        const type = document.getElementById("type").value;
        const priceInput = document.getElementById("price");

        if (type === "แอร์") {
            priceInput.value = "3000";
        } else if (type === "พัดลม") {
            priceInput.value = "2500";
        } else {
            priceInput.value = ""; // เคลียร์ค่าเมื่อไม่ได้เลือก
        }
    }
</script>

</body>
</html>
