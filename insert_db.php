<?php

if(isset($_POST['simpan'])){
    $nim = $_POST['nim'];
    $nama= $_POST['nama'];
    $prodi = $_POST['prodi'];

    include "koneksi.php";

    $insert = $con->query("insert into mahasiswa values('$nim','$nama','$prodi')")
    or die (mysqli_error());

}

?>