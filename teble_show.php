<?php require 'connect.php' ?>
<?php $sql = "SELECT * FROM payment_statement";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตารางใบแจ้งยอดชำระ</title>
</head>
<body>
<style>
.type1 {
    width :100%;
}
.type1, th, td {
    border: 1px solid black;
    border-collapse: collapse;
}
#t01 {
    background-color: #f1f1c1;
}
</style>
<body>
<h1 class="h3 mb-3 fw-normal"><center>ใบแจ้งยอดชำระ</center></h1>
<table style="width:100%">
    <button>ค้นหา</button>
    <button> เพิ่ม</button><br>
<table style="width:100%"><br>
  <tr>
    <th>วัน/เดือน/ที่เเจ้ง</th>
    <th>หมายเลขห้อง</th>
    <th>ราคาห้อง</th>
    <th>ค่านํ้า</th>
    <th>ค่าไฟฟ้า</th>
    <th>รวมเป็นเงิน</th>
    <th>bbb</th>
  </tr>
  <?php foreach ($result as $row) {?>
  <tr>
    <td><?= $row['Day/month/year_Notified'] ?></td>
    <td><?= $row['Room_number'] ?></td>
    <td><?= $row['Room_price'] ?></td>
    <td><?= $row['Water_cosl'] ?></td>
    <td><?= $row['Electricity_bill'] ?></td>
    <td><?= $row['sum_of_money'] ?></td>
    
    <td><button delete>ลบ</button><button>แก้ไข</button></td>
  </tr>
  
  <?php } ?>
  
</table><br>
<button>ย้อนกลับเมนูหลัก</button>
</body>
</html>