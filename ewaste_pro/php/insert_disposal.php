<?php require_once 'db.php';
$ai=$_POST['assignment_id']; $di=$_POST['device_id']; $ri=$_POST['recycle_id'];
$me=mysqli_real_escape_string($conn,$_POST['method']); $dd=$_POST['disposal_date'];
$cn=mysqli_real_escape_string($conn,$_POST['certification_name']);
$cd=isset($_POST['certified_disposal'])?1:0;
if(mysqli_query($conn,"INSERT INTO Hazardous_Disposal(assignment_id,device_id,recycle_id,method,certified_disposal,disposal_date,certification_name) VALUES('$ai','$di','$ri','$me','$cd','$dd','$cn')")) header("Location: ../pages/hazardous.php?success=1");
else echo "Error: ".mysqli_error($conn);
