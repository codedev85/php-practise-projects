<?php
$serverName = 'localhost';
$username = 'root';
$password = '';


$connect = new mysqli($serverName, $username, $password);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

$sql = 'CREATE DATABASE myDB';

if($connect->query($sql) === TRUE){
    echo 'database created successfully';
}else{
    echo 'Error creating database :'. $connect->error;
}

$connect->close();