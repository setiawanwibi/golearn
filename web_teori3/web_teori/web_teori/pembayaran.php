<?php
session_start();
include('koneksi.php');

$errors = [];
$success_message = '';
$package = []; // Inisialisasi $package untuk menghindari undefined variable

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details
$email = $_SESSION['email'];
$sql_user = "SELECT id, nama_lengkap FROM daftar_akun WHERE email = ?";
$stmt = $conn->prepare($sql_user);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit();
}

$registrant_id = $user['id'];
$nama_lengkap = $user['nama_lengkap'];

// Fetch package details if method is GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $package_id = intval($_GET['package_id']);
    
    $sql = "SELECT * FROM paket_pembelajaran WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $package = $result->fetch_assoc();
    } else {
        echo "Invalid package ID.";
        exit();
    }
}

// Process form submission if method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $registrant_id = $user['id'];
    $bank = $_POST['bank'] ?? '';
    $nomor_rekening = $_POST['nomor_rekening'] ?? '';
    $package_id = intval($_POST['package_id']); // Retrieve package_id from hidden input

    // Simple validation
    if (empty($bank)) {
        $errors[] = "Bank harus dipilih.";
    }
    if (empty($nomor_rekening)) {
        $errors[] = "Nomor rekening harus diisi.";
    }

    // If no errors, proceed to insert into database
    if (empty($errors)) {
        $sql = "INSERT INTO pembayaran (package_id, nama_lengkap, email, bank, nomor_rekening, tanggal_pembayaran) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $package_id, $nama_lengkap, $email, $bank, $nomor_rekening);

        if ($stmt->execute()) {
            // Setelah menyimpan berhasil
            $success_message = "Pembayaran berhasil disimpan.";

            // Redirect ke halaman pembayaran berhasil
            header("Location: pembayaran_berhasil.html");
            exit();
        } else {
            $errors[] = "Gagal menyimpan pembayaran.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Go-Learn</title>
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Styles remain the same */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
            color: #007BFF;
        }

        .package {
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .package h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            color: #007BFF;
        }

        .package p {
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }

        .package .price {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .form-group {
            width: 100%;
            max-width: 400px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-group select, .form-group input {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            margin-bottom: 10px;
        }

        button {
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

        button:hover {
            background-color: #0056b3;
            color: #fff;
        }
        .user-info {
            font-weight: bold;
            font-size: 18px;
            color: #333;
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Pembayaran</h2>
        <div class="package">
            <h3><?php echo $package['name']; ?></h3>
            <p><?php echo $package['description']; ?></p>
            <div class="price"><?php echo ($package['price'] == 0 ? "Free" : "Rp " . number_format($package['price'], 0, ',', '.')); ?></div>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <p class="user-info"> <?php echo htmlspecialchars($nama_lengkap); ?></p>


        <form method="post">
            <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
            <div class="form-group">
                <br>
                <label for="bank">Bank</label>
                <select id="bank" name="bank" required>
                    <option value="">Pilih Bank</option>
                    <option value="BNI">Bank Negara Indonesia (BNI)</option>
                    <option value="BRI">Bank Rakyat Indonesia (BRI)</option>
                    <option value="BCA">Bank Central Asia (BCA)</option>
                    <option value="Mandiri">Bank Mandiri</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nomor_rekening">Nomor Rekening</label>
                <input type="text" id="nomor_rekening" name="nomor_rekening" required>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <button type="submit">Bayar Sekarang</button>
        </form>
    </div>
</body>
</html>
