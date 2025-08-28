<?php
$koneksi = mysqli_connect("localhost","root","","websiteku");

// cek koneksi
if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
