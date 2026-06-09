<?php
require_once 'db.php';

$consumer_id     = (int)$_POST['consumer_id'];
$device_id       = (int)$_POST['device_id'];
$point_id        = (int)$_POST['point_id'];
$submission_date = mysqli_real_escape_string($conn, $_POST['submission_date']);
$condition       = mysqli_real_escape_string($conn, $_POST['condition']);
$pickup_address  = mysqli_real_escape_string($conn, $_POST['pickup_address']);

$sql = "INSERT INTO Submission (consumer_id, device_id, point_id, submission_date, `condition`, pickup_address)
        VALUES ($consumer_id, $device_id, $point_id, '$submission_date', '$condition', '$pickup_address')";

if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, "UPDATE Collection_Point SET current_load = current_load + 1 WHERE point_id = $point_id");
    header("Location: ../pages/submission.php?success=1");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>