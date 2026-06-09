<?php require_once 'db.php';
$n=mysqli_real_escape_string($conn,$_POST['name']);
$l=mysqli_real_escape_string($conn,$_POST['location']);
$s=mysqli_real_escape_string($conn,$_POST['specialization']);
if(mysqli_query($conn,"INSERT INTO Sorting_Center(name,location,specialization) VALUES('$n','$l','$s')")) header("Location: ../pages/sorting_center.php?success=1");
else echo "Error: ".mysqli_error($conn);
