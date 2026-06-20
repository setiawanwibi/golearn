<?php
session_start();

// If the user is already logged in, redirect to halamanakun.php
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: halamanakun.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "golearn";

    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM daftar_akun WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $email;
            header("Location: halamanakun.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login GoLearn</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .container {
            display: flex;
            width: 80%;
            max-width: 1200px;
            background-color: #fff;
            margin: 50px auto;
            padding: 0;
            border: none;
            border-radius: 8px;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }

        .welcome-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            background-color: #fff;
            padding: 40px;
            border-radius: 8px 0 0 8px;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }

        .welcome-section img:first-child {
            max-width: 80px;
            height: auto;
            margin-bottom: 20px;
        }

        .welcome-section img:last-child {
            max-width: 400px;
            height: auto;
            margin-bottom: 20px;
        }

        .welcome-section h1 {
            font-size: 32px;
            margin-top: 20px;
            margin-bottom: 20px;
            text-align: left;
        }

        .form-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            background-color: #fff;
            border-radius: 0 8px 8px 0;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }

        .form-section h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .form-section form {
            display: flex;
            flex-direction: column;
        }

        .form-section label {
            font-size: 18px;
            margin-bottom: 10px;
            text-align: left;
        }

        .form-section input[type="text"],
        .form-section input[type="password"] {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-section button[type="submit"] {
            padding: 12px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 18px;
            margin-bottom: 20px;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }

        .form-section button[type="submit"]:hover {
            background-color: #0056b3;
            box-shadow: 0 0 4px rgba(0, 86, 179, 0.5);
        }

        .form-section a {
            color: #007BFF;
            text-decoration: none;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .notification {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #007BFF;
            background-color: #d1ecf1;
            color: #0c5460;
            border-radius: 4px;
            text-align: center;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .notification button {
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }

        .notification button:hover {
            background-color: #0056b3;
            box-shadow: 0 0 4px rgba(0, 86, 179, 0.5);
        }
        </style>
</head>
<body>
    <div class="container">
        <div class="welcome-section">
            <img src="golearn.jpg" alt="">
            <h1>Halo, Selamat Datang Kembali di GoLearn</h1>
            <br><br>
            <img src="logo_login.jpg" alt="GoLearn Logo">
        </div>
        <div class="form-section">
            <h2>Masuk ke GoLearn</h2>
            <?php if (isset($error)): ?>
                <div class="notification"><?php echo $error; ?></div>
            <?php endif; ?>
            <form action="" method="post">
                <label for="email"></label>
                <input type="text" id="email" name="email" placeholder="Email" required>
                <label for="password"></label>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="submit">Masuk</button>
            </form>
            <p>Belum memiliki akun? <a href="daftar_akun.php">Daftar Sekarang</a></p>
        </div>
    </div>
</body>
</html>