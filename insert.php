<?php
include 'connection.php';
 
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$dataInsert = "INSERT INTO user (name, phone_number, email, address) VALUES ('$name', '$phone', '$email', '$address')";

if ($conn->query($dataInsert) === TRUE) {
    echo "Record inserted successfully";
} else {
    echo "Error: " . $conn->error;
}
?>

