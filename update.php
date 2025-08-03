<html>

<head>
    <title>Ubah data Mahasiswa</title>
</head>
<body>
    <h2>Ubah Data Mahasiswa</h2>
    <?php
        $sel = []; // Inisialisasi $sel sebagai array kosong
        if(isset($_GET['nim'])){
            $nim = $_GET['nim'];
            include "koneksi.php";

            $select = mysqli_query($con, "Select * from mahasiswa where nim='$nim'") or die (mysqli_error($con));
            $sel = mysqli_fetch_array($select);
        }    
    ?>

<form method="post" action="update_db.php?nim=<?php echo $nim ?>">
        <table border=0>
            <tr>
                <td class="text-right">Nama</td>
                <td><input type="text" name="nama" value="<?php echo isset($sel['nama']) ? $sel['nama'] : ''; ?>"></td>
            </tr>
            <tr>
                <td class="text-right">Program Studi</td>
                <td><input type="text" name="prodi" value="<?php echo isset($sel['prodi']) ? $sel['prodi'] : ''; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="submit" value="Simpan">Ubah Data</button></td>
            </tr>
        </table>
</form>
</body>
</html>