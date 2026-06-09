<?php require_once 'db.php';
$n=mysqli_real_escape_string($conn,$_POST['name']);
$l=mysqli_real_escape_string($conn,$_POST['location']);
$t=mysqli_real_escape_string($conn,$_POST['type']);
$c=$_POST['capacity'];
if(mysqli_query($conn,"INSERT INTO Collection_Point(name,location,type,capacity,current_load) VALUES('$n','$l','$t','$c',0)")) header("Location: ../pages/collection_points.php?success=1");
else echo "Error: ".mysqli_error($conn);
