<?php 
$servername="localhost";
$username = "root";
$password ="";
$database="improve";

//Creating a connection..

$conn = new mysqli($servername,$username,$password,$database);

//check connection..
if($conn->connect_error){
    die("Connection error.". $conn->connect_error);
}
else{
    echo "Database connected.";
}

//Closing the connection..




?>