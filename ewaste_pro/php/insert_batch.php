<?php require_once 'db.php';
$pi=$_POST['point_id']; $ci=$_POST['center_id']; $td=$_POST['transfer_date']; $dc=$_POST['device_count'];
if(mysqli_query($conn,"INSERT INTO Batch_Transfer(point_id,center_id,transfer_date,device_count) VALUES('$pi','$ci','$td','$dc')")){
  mysqli_query($conn,"UPDATE Collection_Point SET current_load=GREATEST(current_load-'$dc',0) WHERE point_id='$pi'");
  header("Location: ../pages/batch_transfer.php?success=1");
} else echo "Error: ".mysqli_error($conn);
