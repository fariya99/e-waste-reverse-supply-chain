<?php
require_once 'db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$table  = $_POST['table']  ?? $_GET['table']  ?? '';
$id     = $_POST['id']     ?? $_GET['id']      ?? 0;
$id     = (int)$id;

// ── DELETE ──────────────────────────────────────────────────
if ($action === 'delete' && $table && $id) {
    $map = [
        'customer'         => ['Customer',          'consumer_id',  'customer.php'],
        'device'           => ['Device',            'device_id',    'device.php'],
        'submission'       => ['Submission',        'submission_id','submission.php'],
        'collection_point' => ['Collection_Point',  'point_id',     'collection_points.php'],
        'batch'            => ['Batch_Transfer',    'batch_id',     'batch_transfer.php'],
        'center'           => ['Sorting_Center',    'center_id',    'sorting_center.php'],
        'assignment'       => ['Sorting_Assignment','assignment_id','assignment.php'],
        'disposal'         => ['Hazardous_Disposal','disposal_id',  'hazardous.php'],
        'recovery'         => ['Material_Recovery', 'recovery_id',  'recovery.php'],
        'carbon'           => ['Carbon_Credit_Log', 'credit_id',    'carbon.php'],
    ];
    if (isset($map[$table])) {
        [$tbl, $pk, $redirect] = $map[$table];
        mysqli_query($conn, "DELETE FROM `$tbl` WHERE `$pk` = $id");
        header("Location: ../pages/$redirect?deleted=1");
    }
    exit;
}

// ── UPDATE ──────────────────────────────────────────────────
if ($action === 'update' && $table && $id) {

    if ($table === 'customer') {
        $name    = mysqli_real_escape_string($conn, $_POST['name']);
        $city    = mysqli_real_escape_string($conn, $_POST['city']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact']);
        mysqli_query($conn, "UPDATE Customer SET name='$name', city='$city', contact='$contact' WHERE consumer_id=$id");
        header("Location: ../pages/customer.php?updated=1"); exit;
    }

    if ($table === 'device') {
        $cat  = mysqli_real_escape_string($conn, $_POST['category']);
        $br   = mysqli_real_escape_string($conn, $_POST['brand']);
        $mo   = mysqli_real_escape_string($conn, $_POST['model']);
        $yr   = (int)$_POST['manufacture_year'];
        $wt   = (float)$_POST['weight_kg'];
        $hz   = isset($_POST['hazardous_material']) ? 1 : 0;
        mysqli_query($conn, "UPDATE Device SET category='$cat', brand='$br', model='$mo', manufacture_year=$yr, weight_kg=$wt, hazardous_material=$hz WHERE device_id=$id");
        header("Location: ../pages/device.php?updated=1"); exit;
    }

    if ($table === 'submission') {
        $ci   = (int)$_POST['consumer_id'];
        $di   = (int)$_POST['device_id'];
        $pi   = (int)$_POST['point_id'];
        $sd   = mysqli_real_escape_string($conn, $_POST['submission_date']);
        $cond = mysqli_real_escape_string($conn, $_POST['condition']);
        $pa   = mysqli_real_escape_string($conn, $_POST['pickup_address']);
        mysqli_query($conn, "UPDATE Submission SET consumer_id=$ci, device_id=$di, point_id=$pi, submission_date='$sd', `condition`='$cond', pickup_address='$pa' WHERE submission_id=$id");
        header("Location: ../pages/submission.php?updated=1"); exit;
    }

    if ($table === 'collection_point') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $loc  = mysqli_real_escape_string($conn, $_POST['location']);
        $type = mysqli_real_escape_string($conn, $_POST['type']);
        $cap  = (int)$_POST['capacity'];
        $load = (int)$_POST['current_load'];
        mysqli_query($conn, "UPDATE Collection_Point SET name='$name', location='$loc', type='$type', capacity=$cap, current_load=$load WHERE point_id=$id");
        header("Location: ../pages/collection_points.php?updated=1"); exit;
    }

    if ($table === 'batch') {
        $pi = (int)$_POST['point_id'];
        $ci = (int)$_POST['center_id'];
        $td = mysqli_real_escape_string($conn, $_POST['transfer_date']);
        $dc = (int)$_POST['device_count'];
        mysqli_query($conn, "UPDATE Batch_Transfer SET point_id=$pi, center_id=$ci, transfer_date='$td', device_count=$dc WHERE batch_id=$id");
        header("Location: ../pages/batch_transfer.php?updated=1"); exit;
    }

    if ($table === 'center') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $loc  = mysqli_real_escape_string($conn, $_POST['location']);
        $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
        mysqli_query($conn, "UPDATE Sorting_Center SET name='$name', location='$loc', specialization='$spec' WHERE center_id=$id");
        header("Location: ../pages/sorting_center.php?updated=1"); exit;
    }

    if ($table === 'assignment') {
        $ci  = (int)$_POST['center_id'];
        $di  = (int)$_POST['device_id'];
        $ri  = (int)$_POST['recycle_id'];
        $ad  = mysqli_real_escape_string($conn, $_POST['assigned_date']);
        $oc  = mysqli_real_escape_string($conn, $_POST['outcome']);
        mysqli_query($conn, "UPDATE Sorting_Assignment SET center_id=$ci, device_id=$di, recycle_id=$ri, assigned_date='$ad', outcome='$oc' WHERE assignment_id=$id");
        header("Location: ../pages/assignment.php?updated=1"); exit;
    }

    if ($table === 'disposal') {
        $ai  = (int)$_POST['assignment_id'];
        $di  = (int)$_POST['device_id'];
        $ri  = (int)$_POST['recycle_id'];
        $me  = mysqli_real_escape_string($conn, $_POST['method']);
        $cd  = isset($_POST['certified_disposal']) ? 1 : 0;
        $dd  = mysqli_real_escape_string($conn, $_POST['disposal_date']);
        $cn  = mysqli_real_escape_string($conn, $_POST['certification_name']);
        mysqli_query($conn, "UPDATE Hazardous_Disposal SET assignment_id=$ai, device_id=$di, recycle_id=$ri, method='$me', certified_disposal=$cd, disposal_date='$dd', certification_name='$cn' WHERE disposal_id=$id");
        header("Location: ../pages/hazardous.php?updated=1"); exit;
    }

    if ($table === 'recovery') {
        $ai  = (int)$_POST['assignment_id'];
        $di  = (int)$_POST['device_id'];
        $ri  = (int)$_POST['recycle_id'];
        $mn  = mysqli_real_escape_string($conn, $_POST['material_name']);
        $qty = (float)$_POST['quantity_recovered'];
        $val = (float)$_POST['market_value_pkr'];
        $rd  = mysqli_real_escape_string($conn, $_POST['recovery_date']);
        mysqli_query($conn, "UPDATE Material_Recovery SET assignment_id=$ai, device_id=$di, recycle_id=$ri, material_name='$mn', quantity_recovered=$qty, market_value_pkr=$val, recovery_date='$rd' WHERE recovery_id=$id");
        header("Location: ../pages/recovery.php?updated=1"); exit;
    }

    if ($table === 'carbon') {
        $ri  = (int)$_POST['recycle_id'];
        $rdi = (int)$_POST['recorded_id'];
        $cr  = (float)$_POST['credits'];
        $ac  = mysqli_real_escape_string($conn, $_POST['action']);
        mysqli_query($conn, "UPDATE Carbon_Credit_Log SET recycle_id=$ri, recorded_id=$rdi, credits=$cr, action='$ac' WHERE credit_id=$id");
        header("Location: ../pages/carbon.php?updated=1"); exit;
    }
}
echo "Invalid request.";
