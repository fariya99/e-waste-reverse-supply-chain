<?php
require_once '../php/db.php';
$active_page = 'assignments';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Sorting_Assignment WHERE assignment_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Assignments — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Processing</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Assignments</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Processing</div><h1>Sorting Assignments</h1><p>Assign devices to recycling centers for processing</p></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Assignment created.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Assignment updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Assignment deleted.</div><?php endif; ?>
    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Assignment':'Create Assignment' ?></div><div class="panel-subtitle"><?= $edit?'Update assignment details':'Assign a device to a sorting facility' ?></div></div><?php if($edit): ?><a href="assignment.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_assignment.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="assignment"><input type="hidden" name="id" value="<?= $edit['assignment_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Recycling Center *</label><select name="center_id" required><option value="">Select</option><?php $r=mysqli_query($conn,"SELECT center_id,name FROM Sorting_Center ORDER BY name"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['center_id']}'" . ($edit&&$edit['center_id']==$row['center_id']?' selected':'') . ">{$row['name']}</option>"; ?></select></div>
              <div class="field-group"><label class="field-label">Device *</label><select name="device_id" required><option value="">Select</option><?php $r=mysqli_query($conn,"SELECT device_id,brand,model FROM Device ORDER BY brand"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['device_id']}'" . ($edit&&$edit['device_id']==$row['device_id']?' selected':'') . ">{$row['brand']} {$row['model']}</option>"; ?></select></div>
              <div class="field-group"><label class="field-label">Recycler ID *</label><input type="number" name="recycle_id" value="<?= $edit['recycle_id']??'' ?>" placeholder="ID" required></div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Assigned Date *</label><input type="date" name="assigned_date" value="<?= $edit['assigned_date']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Outcome</label><select name="outcome"><?php foreach(['Recycled','Disposed','Reused'] as $o) echo "<option value='$o'".($edit&&$edit['outcome']==$o?' selected':'').">$o</option>"; ?></select></div>
              </div>
              <button type="submit"><?= $edit?'Save Changes':'Create Assignment' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Assignment Log</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Sorting_Assignment"))[0] ?> assignments</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Center</th><th>Device</th><th>Date</th><th>Outcome</th><th>Actions</th></tr></thead>
            <tbody><?php
              $sql="SELECT sa.assignment_id,sc.name AS center,CONCAT(d.brand,' ',d.model) AS device,sa.assigned_date,sa.outcome FROM Sorting_Assignment sa JOIN Sorting_Center sc ON sa.center_id=sc.center_id JOIN Device d ON sa.device_id=d.device_id ORDER BY sa.assigned_date DESC";
              $result=mysqli_query($conn,$sql);
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='6'>No assignments yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
                $bc=$row['outcome']=='Recycled'?'badge-green':($row['outcome']=='Reused'?'badge-blue':'badge-red');
            ?><tr>
                <td class="td-mono"><?= $row['assignment_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['center']) ?></td>
                <td><?= htmlspecialchars($row['device']) ?></td>
                <td class="td-mono"><?= $row['assigned_date'] ?></td>
                <td><span class="badge <?= $bc ?>"><?= $row['outcome'] ?></span></td>
                <td><div class="action-btns">
                  <a href="assignment.php?edit=<?= $row['assignment_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('assignment',<?= $row['assignment_id'] ?>,'Assignment #<?= $row['assignment_id'] ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Assignments Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
