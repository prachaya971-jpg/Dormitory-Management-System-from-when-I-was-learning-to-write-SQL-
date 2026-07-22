<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <style>
        body {
            background-image: url("2017-12-28.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed; 
            background-size: cover;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .menu-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(8px);
            max-width: 350px;
        }

        h1 {
            color: #004949;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .menu-button {
            width: 100%;
            height: 50px;
            font-size: 20px;
            margin: 12px 0;
            border: none;
            border-radius: 25px;
            background-color: #004949;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .menu-button:hover {
            background-color:rgb(0, 48, 48);
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
        }

        .menu-button:active {
            background-color: #3e8e41;
            transform: translateY(0);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
<main class="menu-container">
    <h1>ระบบฐานข้อมูลหอพักบ้านรัตนา</h1>
    <input type="button" class="menu-button" value="ข้อมูลลูกค้า" onclick="window.location.href='custom/Customer information.php';">
    <input type="button" class="menu-button" value="ข้อมูลห้องพัก" onclick="window.location.href='room/room information.php';">
    <input type="button" class="menu-button" value="ข้อมูลการเช่าห้อง" onclick="window.location.href='rental/rental_information.php';">
    <input type="button" class="menu-button" value="แจ้งยอดชำระ" onclick="window.location.href='generate_receipt.php';">
    <input type="button" class="menu-button" value="ออกจากระบบ" onclick="window.location.href='login.php';">
</main>
</body>
</html>
