<?php require_once 'db.php';
$ci=$_POST['center_id']; $di=$_POST['device_id']; $ri=$_POST['recycle_id'];
$ad=$_POST['assigned_date']; $oc=mysqli_real_escape_string($conn,$_POST['outcome']);
if(mysqli_query($conn,"INSERT INTO Sorting_Assignment(center_id,device_id,recycle_id,assigned_date,outcome) VALUES('$ci','$di','$ri','$ad','$oc')")){
  if($oc==='Disposed'){ $nid=mysqli_insert_id($conn); mysqli_query($conn,"INSERT INTO Hazardous_Disposal(assignment_id,device_id,recycle_id,certified_disposal) VALUES('$nid','$di','$ri',FALSE)"); }
  header("Location: ../pages/assignment.php?success=1");
} else echo "Error: ".mysqli_error($conn);
