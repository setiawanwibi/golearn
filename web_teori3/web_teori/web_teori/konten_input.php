<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Konten Pembelajaran</title>
</head>
<body>
    <form action="insert_konten.php" method="post" enctype="multipart/form-data">
        <label for="nama_kursus">Nama Kursus:</label><br>
        <input type="text" id="nama_kursus" name="nama_kursus" required><br><br>
        
        <label for="tanggal">Tanggal:</label><br>
        <input type="date" id="tanggal" name="tanggal" required><br><br>
        
        <label for="waktu">Waktu:</label><br>
        <input type="time" id="waktu" name="waktu" required><br><br>
        
        <label for="pengajar">Pengajar:</label><br>
        <input type="text" id="pengajar" name="pengajar" required><br><br>
        
        <label for="gambar">Upload Gambar:</label><br>
        <input type="file" id="gambar" name="gambar" required><br><br>
        
        <input type="submit" value="Submit">
    </form>
</body>
</html>
