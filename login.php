<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://getbootstrap.com/docs/5.2/dist/css/bootstrap.min.css">
    <title>Login - Baan Rattana Dormitory</title>
    <style>
        body {
            background-image: url('2017-12-28.jpg'); /* Replace with your image path */
            background-size: cover;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }
        .form-signin {
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(8px);
            max-width: 400px;
        }
        img {
            display: block;
            margin: 0 auto 20px auto;
        }
        h1 {
            color: #005A5A;
            text-align: center;
            margin-bottom: 20px;
        }
        button {
            background-color: #005A5A;
            border-color: #004949;
        }
        button:hover {
            background-color: #004949;
            border-color: #003E3E;
        }
        .form-floating label {
            color: #005A5A;
        }
    </style>
</head>
<body>

<main class="form-signin">
    <form method="POST" action="">
        <img src="Salford___Co.-removebg-preview.png" alt="Dormitory Logo" width="150" height="150">
        <h1 class="h3 mb-3 fw-normal">Baan Rattana Dormitory</h1>
        <h1 class="h5 mb-3 fw-normal">Please enter your password</h1>
        
        <div class="form-floating mb-3">
            <input type="text" name="Username" class="form-control" placeholder="Username" required>
            <label for="Username">Username</label>
        </div>
        <div class="form-floating mb-4">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <label for="password">Password</label>
        </div>
        <button class="w-100 btn btn-lg btn-primary" type="submit">Login</button>
    </form>
</main>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['Username'];
    $pass = $_POST['password'];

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

    // Use backticks around the table name to avoid conflicts with reserved keywords
    $stmt = $conn->prepare("SELECT * FROM `log in` WHERE Username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        header("Location: /โปรเจค/menu.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>
