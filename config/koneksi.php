<?php
$conn = mysqli_connect("localhost", "root", "", "galeri_antik");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>