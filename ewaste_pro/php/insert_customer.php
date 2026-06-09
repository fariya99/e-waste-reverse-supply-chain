<?php require_once 'db.php';
$name=mysqli_real_escape_string($conn,$_POST['name']);
$city=mysqli_real_escape_string($conn,$_POST['city']);
$contact=mysqli_real_escape_string($conn,$_POST['contact']);
if(mysqli_query($conn,"INSERT INTO Customer(name,city,contact) VALUES('$name','$city','$contact')")) header("Location: ../pages/customer.php?success=1");
else echo "Error: ".mysqli_error($conn);
