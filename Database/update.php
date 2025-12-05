<?php 
require("database.php");

$sql = "UPDATE users SET name='Ram' where id =5";

if ($conn->query($sql)===TRUE){
    echo " YOU have updated successfully.";

}
else{
    die("Failed to update.");

}
$conn->close();

?>