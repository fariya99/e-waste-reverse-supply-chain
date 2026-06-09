<?php require_once 'db.php';
$cat=mysqli_real_escape_string($conn,$_POST['category']);
$br=mysqli_real_escape_string($conn,$_POST['brand']);
$mo=mysqli_real_escape_string($conn,$_POST['model']);
$yr=$_POST['manufacture_year']; $wt=$_POST['weight_kg'];
$hz=isset($_POST['hazardous_material'])?1:0;
if(mysqli_query($conn,"INSERT INTO Device(category,brand,model,manufacture_year,weight_kg,hazardous_material) VALUES('$cat','$br','$mo','$yr','$wt','$hz')")) header("Location: ../pages/device.php?success=1");
else echo "Error: ".mysqli_error($conn);
