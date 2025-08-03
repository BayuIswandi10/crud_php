<!DOCTYPE html>
<html>
<head>
    <title>Formulir Mahasiswa</title>
</head>
<body>
    <h2>Formulir Mahasiswa</h2>
    
    <form method="post" action="insert_db.php">
        <label for="nim">NIM:</label>
        <input type="text" name="nim" id="nim" required><br><br>

        <label for="nama">Nama:</label>
        <input type="text" name="nama" id="nama" required><br><br>

        <label for="prodi">Program Studi:</label>
        <input type="text" name="prodi" id="prodi" required><br><br>

        <input type="submit" name="simpan" value="Simpan" >
    </form>
</body>
</html>
