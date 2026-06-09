<?php require_once 'db.php';
$ai=$_POST['assignment_id']; $di=$_POST['device_id']; $ri=$_POST['recycle_id'];
$mn=mysqli_real_escape_string($conn,$_POST['material_name']);
$qty=$_POST['quantity_recovered']; $val=$_POST['market_value_pkr']; $rd=$_POST['recovery_date'];
if(mysqli_query($conn,"INSERT INTO Material_Recovery(assignment_id,device_id,recycle_id,material_name,quantity_recovered,market_value_pkr,recovery_date) VALUES('$ai','$di','$ri','$mn','$qty','$val','$rd')")) header("Location: ../pages/recovery.php?success=1");
else echo "Error: ".mysqli_error($conn);
