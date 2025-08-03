<?php
function sukses(){
    echo "<script>alert('Data berhasil dihapus.'); window.location.href = 'read.php';</script>";
}
function gagal(){
    echo "<script>alert('Gagal menghapus data.'); window.history.go(-1);</script>";
}

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    include "koneksi.php";

    // Melakukan query delete
    $delete = mysqli_query($con, "DELETE FROM mahasiswa WHERE nim='$nim'") or die(mysqli_error($con));

    if ($delete) {
        sukses();
    } else {
        gagal();
    }
}
?>