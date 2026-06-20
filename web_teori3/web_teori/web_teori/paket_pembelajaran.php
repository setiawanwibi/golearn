<?php
include('koneksi.php');

$sql = "SELECT * FROM paket_pembelajaran";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Pembelajaran - Go-Learn</title>
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Your existing CSS */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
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

        .logo img {
            margin-left: 10%;
            max-height: 80px;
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
            gap: 15px;
        }

        .auth a {
            text-decoration: none;
            color: #007BFF;
            font-weight: 500;
            padding: 10px 20px;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 5px;
            border: 1px solid #007BFF;
        }

        .auth a:hover {
            background-color: #007BFF;
            color: #fff;
        }

        .package-section {
            width: 90%;
            margin: 50px auto;
            text-align: center;
        }

        .package-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
            color: #007BFF;
        }

        .package-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .package {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .package:hover {
            transform: scale(1.05);
        }

        .package h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 10px;
            color: #007BFF;
        }

        .package p {
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        .package .price {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .package .free {
            color: #28a745;
        }

        .package a {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007BFF;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 5px;
            font-family: 'Roboto', sans-serif;
        }

        .package a:hover {
            background-color: #0056b3;
            color: #fff;
        }
    </style>
    <script>
        function confirmSelection(event) {
            const userConfirmed = confirm("Apakah Anda yakin ingin memilih paket ini?");
            if (!userConfirmed) {
                event.preventDefault();
            }
        }

        function showConfirmation(event) {
            event.preventDefault();
            const userConfirmed = confirm("Anda perlu membeli paket pembelajaran terlebih dahulu. Apakah Anda ingin melihat paket pembelajaran yang tersedia?");
            if (userConfirmed) {
                window.location.href = "paket_pembelajaran.php";
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const links = document.querySelectorAll('.package a');
            links.forEach(link => {
                link.addEventListener('click', confirmSelection);
            });

            const kontenPembelajaranLink = document.querySelector('nav ul li:nth-child(2) a');
            kontenPembelajaranLink.addEventListener('click', showConfirmation);
        });
    </script>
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
                    <li><a href="kontenakun.php"><i class='bx bxs-graduation'></i>Konten Pembelajaran</a></li>
                    <li><a href="paket_pembelajaran.php" class="active"><i class='bx bx-file'></i>Paket Pembelajaran</a></li>
                    <li><a href="about_akun.php"><i class='bx bxs-group'></i>About</a></li>
                    <li><a href="login.php"><i class='bx bx-log-out'></i>Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section class="package-section" id="paket">
            <h2>Paket Pembelajaran</h2>
            <div class="package-grid">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='package'>";
                        echo "<h3>" . htmlspecialchars($row["name"]) . "</h3>";
                        echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
                        echo "<div class='price'>" . ($row["price"] == 0 ? "Free" : "Rp " . number_format($row["price"], 0, ',', '.')) . "</div>";
                        if ($row["price"] == 0) {
                            echo "<a href='kontenakun_locked.php?package_id=" . $row["id"] . "'>Coba Sekarang</a>";
                        } else {
                            echo "<a href='pembayaran.php?package_id=" . $row["id"] . "'>Daftar Sekarang</a>";
                        }
                        echo "</div>";
                    }
                } else {
                    echo "No packages found";
                }
                $conn->close();
                ?>
            </div>
        </section>
    </main>
</body>
</html>
