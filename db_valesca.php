<?php

$host = 'localhost';
$username = 'u634593617_admin';
$password = 'Mbahking555';
$dbname = 'u634593617_db_valesca';

//Create conncetion to MySQL
$conn = new mysqli ($host, $username, $password, $dbname);
//Ngecek koneksi
if($conn->connect_error){
    die("Failed to connect".$conn->connect_error);
}

?>