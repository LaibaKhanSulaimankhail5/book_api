<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_api_db";

$conn = new mysqli($servername,$username,$password,$dbname);

if ($conn->connect_error){
 die("Connection failed");
}

echo "Database Connected Successfully";
?>