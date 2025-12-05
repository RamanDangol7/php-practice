<?php

require('database.php');

function hash_pw($password){
    return (password_hash($password,PASSWORD_DEFAULT));
}

$stmt=$conn->prepare("INSERT INTO users(name, email, password)
                    VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);

$name="Gwen";
$email="gwen123@gmail.com";
$password=hash_pw("12345");
$stmt->execute();

$name="Robert";
$email="robert123@gmail.com";
$password=hash_pw("12345");

$stmt->execute();

echo "New records inserted successfullly.";
$stmt->close();
$conn->close();
?>