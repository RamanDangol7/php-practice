<?php 
require("database.php");

$sql = "SELECT id,name,email FROM users";
$result =$conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "id:" .$row["id"]. "Name:".$row["name"]."email:".$row["email"]."<br>";
    }
   
} else{
        echo "0 results";
    }
    $conn->close();
?>