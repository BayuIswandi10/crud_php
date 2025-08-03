<?php

    $host = "localhost";
    $db="crud_php";
    $user="root";
    $password="";

    $con = mysqli_connect($host,$user,$password,$db);

    if(mysqli_connect_error()){
        echo "Failed to connect MySQL: ".mysqli_connect_error();

    }else{
        echo "koneksi sukses";
    }



?>
