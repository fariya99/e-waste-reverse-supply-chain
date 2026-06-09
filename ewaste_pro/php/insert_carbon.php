<?php require_once 'db.php';
$ri=$_POST['recycle_id']; $rdi=$_POST['recorded_id']; $cr=$_POST['credits'];
$ac=mysqli_real_escape_string($conn,$_POST['action']);
if(mysqli_query($conn,"INSERT INTO Carbon_Credit_Log(recycle_id,recorded_id,credits,action) VALUES('$ri','$rdi','$cr','$ac')")) header("Location: ../pages/carbon.php?success=1");
else echo "Error: ".mysqli_error($conn);
