<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "golearn";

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
    <title>E-Learning</title>
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #333;
        }

        header {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
            position: sticky;
            top: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            margin: 0 auto;
        }

        .logo h1 {
            margin: 0;
            color: #007BFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        .logo img {
            margin-left: 10%;
            max-height: 80px;
            /* Adjust the height as necessary */
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 20px;
        }

        nav ul li {
            display: inline;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 10px 20px;
            transition: background-color 0.3s ease, color 0.3s ease;
            display: flex;
            align-items: center;
            border-radius: 5px;
        }

        nav ul li a i {
            margin-right: 8px;
        }

        nav ul li a:hover, nav ul li a.active {
            background-color: #007BFF;
            color: #fff;
        }

        .auth {
            display: flex;
            gap: 10px;
        }

        .auth a {
            text-decoration: none;
            color: #007BFF;
            font-weight: 500;
            padding: 5px 10px;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 5px;
            border: 1px solid #007BFF;
        }

        .auth a:hover {
            background-color: #007BFF;
            color: #fff;
        }

        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 0;
            background: #007BFF;
            color: #fff;
        }

        .hero-content {
            max-width: 50%;
            text-align: left;
        }

        .hero-content h2 {
            font-size: 36px;
            margin-bottom: 15px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        .hero-content p {
            font-size: 16px;
            margin-bottom: 15px;
            font-family: 'Roboto', sans-serif;
        }

        .hero-content button {
            padding: 10px 20px;
            font-size: 14px;
            background-color: #fff;
            color: #007BFF;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 5px;
            font-family: 'Roboto', sans-serif;
        }

        .hero-content button:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .hero-image {
            max-width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 60%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .content-section {
            width: 90%;
            margin: 30px auto;
        }

        .content-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            margin-bottom: 15px;
            color: #007BFF;
            text-align: center;
        }

        .video-grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .video {
            flex: 1;
            min-width: 250px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .video iframe {
            width: 100%;
            height: 150px;
            border: none;
        }

        .package-section {
            width: 90%;
            margin: 30px auto;
            text-align: center;
            overflow-x: auto;
            white-space: nowrap;
        }

        .package-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            margin-bottom: 15px;
            color: #007BFF;
        }

        .package-grid {
            display: flex;
            gap: 15px;
            flex-wrap: nowrap;
            justify-content: flex-start;
        }

        .package {
            display: inline-block;
            width: 200px;
            height: 320px; /* Fixed height */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            padding: 15px;
            transition: transform 0.3s ease;
            margin-right: 15px;
            text-align: left;
        }

        .package:hover {
            transform: scale(1.05);
        }

        .package img {
            width: 100%;
            height: 150px; /* Fixed height for image */
            object-fit: cover; /* Ensure the image covers the area without distortion */
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .package h4 {
            font-size: 16px;
            margin-bottom: 5px;
            color: #007BFF;
        }

        .package p {
            font-family: 'Roboto', sans-serif;
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 5px;
        }

        .package .price {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .package .free {
            color: #28a745;
        }

        .package button {
            padding: 5px 10px;
            font-size: 12px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 5px;
            font-family: 'Roboto', sans-serif;
        }

        .package button:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .jadwal {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 5px;
        }

        h2{
            margin-left: 32rem;
            color: #007BFF;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="golearn.jpg" alt="Go-Learn Logo">
            </div>
            <nav>
                <ul>
                    <li><a href="halamanakun.php"><i class='bx bxs-home'></i>Home</a></li>
                    <li><a href="konten.php" class="active"><i class='bx bxs-graduation'></i>Konten Pembelajaran</a></li>
                    <li><a href="paket_pembelajaran.php"><i class='bx bx-file'></i>Paket Pembelajaran</a></li>
                    <li><a href="about_akun.php"><i class='bx bxs-group'></i>About</a></li>
                    <li><a href="login.php"><i class='bx bx-log-out'></i>Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <h2>Konten Pembelajaran</h2>
        <section class="package-section" id="paket">
            <div class="package-grid">
                <?php
                $sql = "SELECT nama_kursus, tanggal, waktu, pengajar, gambar FROM konten_pembelajaran";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // Determine the URL based on the course name
                        $url = '#';
                        switch ($row["nama_kursus"]) {
                            case 'Fisika':
                                $url = 'fisika_locked.php';
                                break;
                            case 'Matematika':
                                $url = 'matematika.php';
                                break;
                            case 'Biologi':
                                $url = 'biologi.php';
                                break;
                            case 'Kimia':
                                $url = 'kimia.php';
                                break;
                        }

                        echo "<div class='package'>";
                        echo "<img src='uploads/" . $row["gambar"] . "' alt='Belajar Pictures'>";
                        echo "<p class='jadwal'>" . $row["tanggal"] . " | " . $row["waktu"] . "</p>";
                        echo "<h4>" . $row["nama_kursus"] . "</h4>";
                        echo "<a href='$url'><button>Masuk</button></a>";
                        echo "</div>";
                    }
                } else {
                    echo "0 results";
                }
                $conn->close();
                ?>
            </div>
        </section>
    </main>
</body>
</html>
