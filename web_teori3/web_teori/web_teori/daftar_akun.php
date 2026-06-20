<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun GoLearn</title>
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
            <br>
            <br>
            <img src="logo_login.jpg" alt="GoLearn Logo">
        </div>
        <div class="form-section">
            <h2>Daftar Akun GoLearn</h2>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $servername = "localhost";
                $username_db = "root";
                $password_db = "";
                $dbname = "golearn";

                $conn = new mysqli($servername, $username_db, $password_db, $dbname);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $nama_lengkap = $conn->real_escape_string($_POST['Nama_Lengkap']);
                $email = $conn->real_escape_string($_POST['Email']);
                $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_BCRYPT);

                $sql = "INSERT INTO daftar_akun (nama_lengkap, email, password) VALUES ('$nama_lengkap', '$email', '$password')";

                if ($conn->query($sql) === TRUE) {
                    echo '<div class="notification">
                            <p>Pendaftaran Berhasil!</p>
                            <button onclick="window.location.href=\'login.php\'">Kembali ke halaman login</button>
                          </div>';
                } else {
                    echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }

                $conn->close();
            } else {
            ?>
            <form action="" method="post">
                <label for="Nama_Lengkap"></label>
                <input type="text" id="Nama_Lengkap" name="Nama_Lengkap" placeholder="Nama Lengkap" required>
                <label for="Email"></label>
                <input type="text" id="Email" name="Email" placeholder="Email" required>
                <label for="password"></label>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="submit">Daftar</button>
            </form>
            <?php
            }
            ?>
            <p>Sudah memiliki akun? <a href="login.php">Masuk Sekarang</a></p>
        </div>
    </div>
</body>
</html>
