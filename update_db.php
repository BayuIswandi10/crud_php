<?php
    function sukses(){
        echo "<script>alert('Data berhasil diubah.');
        window.location.href ='read.php';</script>";
    }
    function gagal(){
        echo "<script>alert('Gagal menyimpan');window.history.go(-1);</script>";
    }
    if(isset($_GET['nim'])){
        $nama = $_POST['nama'];
        $nim = $_GET['nim'];
        $prodi = $_POST['prodi'];

        include "koneksi.php";

        $update = mysqli_query($con, "Update mahasiswa set nama='$nama', prodi='$prodi' where nim='$nim'")
        or die(mysqli_error($con));

        if($update){
            sukses();
        }
        else{
            gagal();
        }
    }
?>