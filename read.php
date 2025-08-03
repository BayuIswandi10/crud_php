<?php

include "koneksi.php";

?>

<head>
    <title>Lihat Data Mahasiswa</title>
    <script>
        function konfirmasiHapus(nim) {
            var konfirmasi = confirm("Apakah Anda yakin ingin menghapus data dengan NIM " + nim + "?");
            if (konfirmasi) {
                window.location.href = 'delete_db.php?nim=' + nim;
            }
        }
    </script>
</head>
<body>
    <h2>Lihat Data Mahasiswa</h2>
    <table border="1" cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>

<?php
    $baris=1;
    $view = mysqli_query($con, "Select * from mahasiswa");
    while ($row = mysqli_fetch_array($view)){
        ?>
    <tr>
        <td>
            <?php echo $baris ?>
        </td>
        <td>
            <?php echo $row['nim'] ?>
        </td>
        <td>
            <?php echo $row['nama'] ?>
        </td>
        <td>
            <?php echo $row['prodi'] ?>
        </td>  
        <td>
            <a href="update.php?nim=<?php echo $row['nim'] ?>">Ubah</a> |
            <a href="javascript:void(0);" onclick="konfirmasiHapus('<?php echo $row['nim'] ?>')">Hapus</a>
        </td>
    </tr>
<?php
    $baris++;         
    }
    ?>
 </table>
</body>