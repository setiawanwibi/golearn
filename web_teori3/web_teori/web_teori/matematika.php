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

        .content {
            padding: 20px;
        }

        .section-title {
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
            min-width: 300px; /* Adjusted minimum width */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .video iframe {
            width: 100%;
            height: 200px; /* Adjusted height */
            border: none;
        }

        .ebook-list {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .ebook-item {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 200px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .ebook-item:hover {
            transform: translateY(-5px);
        }

        .ebook-cover {
            max-width: 100%;
            height: auto;
        }

        .ebook-content {
            padding: 15px;
        }

        .ebook-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            margin: 10px 0;
            color: #007BFF;
        }

        .ebook-link {
            text-decoration: none;
            color: #007BFF;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .ebook-link:hover {
            color: #0056b3;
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
                    <li><a href="kontenakun.php" class="active"><i class='bx bxs-graduation'></i>Konten Pembelajaran</a></li>
                    <li><a href="paket_pembelajaran.php" ><i class='bx bx-file'></i>Paket Pembelajaran</a></li>
                    <li><a href="about.html"><i class='bx bxs-group'></i>About</a></li>
                    <li><a href="login.php"><i class='bx bx-log-out'></i>Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="content">
        <section>
            <h2 class="section-title">Konten Video Pembelajaran</h2>
            <div class="video-grid">
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/HEUDGXvmJ4Q" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/UvifjDbvkJ8" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/IGyif0hYi2k" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/RbBnsSugax4" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/fKE_dXrypOs" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/EGx37DE1GCE" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/OJrffDuVXjM" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/3YCRAse9irs" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/U2eqQlhHyE0" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/xefe-f5GxBI" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/mk1j0qqhT7E" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/klrfld-aJ6Q" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </section>
        <section>
            <h2 class="section-title">Konten E-Book</h2>
            <div class="ebook-list">
                <div class="ebook-item">
                    <img class="ebook-cover" src="matematikax.png" alt="Book Cover">
                    <div class="ebook-content">
                        <h3 class="ebook-title">Matematika Kelas X</h3>
                        <a class="ebook-link" href="https://static.buku.kemdikbud.go.id/content/pdf/bukuteks/k13/bukusiswa/Kelas%20X%20Matematika%20BS%20press.pdf" target="_blank">Baca E-Book</a>
                    </div>
                </div>
                <div class="ebook-item">
                    <img class="ebook-cover" src="matematikax.png" alt="Book Cover">
                    <div class="ebook-content">
                        <h3 class="ebook-title">Matematika Kelas X</h3>
                        <a class="ebook-link" href="https://static.buku.kemdikbud.go.id/content/pdf/bukuteks/k13/bukusiswa/Kelas%20X%20Matematika%20BS%20press.pdf" target="_blank">Baca E-Book</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
