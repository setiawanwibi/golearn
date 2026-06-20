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

        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 0;
            background: #007BFF;
            color: #fff;
        }

        .hero-content {
            max-width: 50%;
            text-align: left;
        }

        .hero-content h2 {
            font-size: 48px;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 20px;
            font-family: 'Roboto', sans-serif;
        }

        .hero-content button {
            padding: 15px 30px;
            font-size: 18px;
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
            width: 80%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .content-section {
            width: 90%;
            margin: 50px auto;
        }

        .content-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
            color: #007BFF;
            text-align: center;
        }

        .video-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .video {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .video iframe {
            width: 100%;
            height: 200px;
            border: none;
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

        .package button {
            padding: 10px 20px;
            font-size: 16px;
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

        .about-section {
            width: 90%;
            margin: 50px auto;
            text-align: center;
        }

        .about-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
            color: #007BFF;
        }

        .about-section p {
            font-family: 'Roboto', sans-serif;
            font-size: 18px;
            color: #666;
            margin-bottom: 20px;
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
                    <li><a href="halaman.php" class="active"><i class='bx bxs-home'></i>Home</a></li>
                    <li><a href="daftar_akun.php"><i class='bx bxs-graduation'></i>Konten Pembelajaran</a></li>
                    <li><a href="daftar_akun.php"><i class='bx bx-file'></i>Paket Pembelajaran</a></li>
                    <li><a href="about_akun.php"><i class='bx bxs-group'></i>About</a></li>
                </ul>
            </nav>
            <div class="auth">
                <a href="login.php">Masuk</a>
                <a href="daftar_akun.php">Daftar</a>
            </div>
        </div>
    </header>
    <main>
        <section class="hero" id="home">
            <div class="hero-content">
                <h2>Belajar dengan Fleksibel, Sukses dengan Nyata!</h2>
                <p>Kami memahami bahwa setiap individu memiliki kebutuhan belajar yang berbeda. 
                Oleh karena itu, kami menawarkan solusi pembelajaran yang bisa diakses kapan saja dan di mana saja.</p>
                <button>Discover more</button>
            </div>
            <div class="hero-image">
                <img src="belajar.jpg" alt="Belajar Pictures">
            </div>
        </section>
        <section class="content-section" id="konten">
            <h2>Konten Pembelajaran</h2>
            <div class="video-grid">
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/WalksHefHeg?si=0MywkP_YvdDSVR00" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/Jdd5X9VD0gg?si=-lIHbx79qddQ7Kvo" frameborder="0" allowfullscreen></iframe>
                </div>
                <div class="video">
                    <iframe src="https://www.youtube.com/embed/gNWkwX6uHbY?si=1wEcX_vhtoTJEaT_" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </section>
        <br>
        <br>
        <br>
        <br>
        <section class="package-section" id="paket">
            <h2>Paket Pembelajaran</h2>
            <div class="package-grid">
                <div class="package">
                    <h3>Paket Gratis</h3>
                    <p>Akses ke materi dasar dan video pembelajaran.</p>
                    <div class="price free">Free</div>
                    <button>Mulai Sekarang</button>
                </div>
                <div class="package">
                    <h3>Paket Standar</h3>
                    <p>Akses ke materi lanjutan dan video pembelajaran lengkap.</p>
                    <div class="price">Rp 150,000 / bulan</div>
                    <button>Daftar Sekarang</button>
                </div>
            </div>
        </section>
        <br>
        <br>
        <br>
        <br>
        <section class="about-section" id="about">
            <h2>About Us</h2>
            <p>"Go-Learn" adalah platform pembelajaran online yang inovatif dan interaktif. Dengan teknologi canggih.</p>
            <p>Go-Learn menyediakan akses mudah ke berbagai kursus, seminar, dan materi pembelajaran yang disesuaikan dengan kebutuhan Anda.
            Fitur-fitur seperti kelas langsung, tugas interaktif, dan forum diskusi memastikan pengalaman belajar yang menarik dan kolaboratif. 
            Temukan potensi Anda dengan Go-Learn, di mana pembelajaran bertemu kenyamanan online.</p>  
        </section>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('section');
            const navLi = document.querySelectorAll('nav ul li a');
            let scrolledOnce = false;

            window.addEventListener('scroll', () => {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
                        current = section.getAttribute('id');
                    }
                });

                navLi.forEach(a => {
                    a.classList.remove('active');
                    if (a.getAttribute('href').includes(current)) {
                        a.classList.add('active');
                    }
                });

                if (!scrolledOnce && window.scrollY > 0) {
                    document.querySelector('konten').scrollIntoView({ behavior: 'smooth' });
                    scrolledOnce = true;
                }

            });
        });
    </script>
</body>
</html>