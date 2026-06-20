<?php
$servername = "localhost"; // Adjust the server name if needed
$username = "root"; // Adjust the username if needed
$password = ""; // Adjust the password if needed
$dbname = "golearn";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_kursus = $_POST['nama_kursus'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $pengajar = $_POST['pengajar'];
    $gambar = $_FILES['gambar']['name'];
    
    // Upload the image
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);

    $sql = "INSERT INTO konten_pembelajaran (nama_kursus, tanggal, waktu, pengajar, gambar)
            VALUES ('$nama_kursus', '$tanggal', '$waktu', '$pengajar', '$gambar')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
