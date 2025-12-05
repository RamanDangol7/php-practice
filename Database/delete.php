<?php 
require("database.php");

$sql = "DELETE FROM users where id=4";

if($conn->query($sql)=== TRUE){
   
    echo "You have successfully deleted the data id number";
}
else{
    die("Failed to delete.");
}
$conn->close();


?>