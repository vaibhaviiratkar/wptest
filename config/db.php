<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "wp_fullstack_test";

$conn = new mysqli($host,$user,$password,$database);

if($conn->connect_error){
    die("Connection failed : ".$conn->connect_error);
}
?>