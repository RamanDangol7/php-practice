<?php
require('database.php');

$sql = "INSERT INTO users(name,email,password)
        VALUES ('Saira', 'saira456@gmail.com', '12345')";

if($conn->query($sql) === TRUE){
    echo "New record insert successfully.<br>";

    $last_id = $conn->insert_id;
    echo "The last inserted data is ".$last_id;
}
else{
    echo "Failed to insert the record.";
}

$conn->close();
?>