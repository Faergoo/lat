<?php

$host = 'localhost';
$u =  'root';
$p = '';
$db = 'tes';

$conn = mysqli_connect('localhost', 'root', '', 'tes' ) ;
if (!$conn){
die('koneksi gagal' . mysqli_connect_error());
}

