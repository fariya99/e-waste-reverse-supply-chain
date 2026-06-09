<?php
require_once '../php/db.php';
$active_page = 'submissions';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Submission WHERE submission_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Submissions — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Data Entry</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Submissions</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Data Entry</div><h1>Device Submissions</h1><p>Record device drop-offs and home collection requests</p></div></div>

    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Submission recorded successfully.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Submission updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Submission deleted.</div><?php endif; ?>

    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit ? 'Edit Submission' : 'New Submission' ?></div><div class="panel-subtitle"><?= $edit ? 'Update submission record' : 'Link a customer, device, and collection point' ?></div></div><?php if($edit): ?><a href="submission.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit ? '../php/crud.php' : '../php/insert_submission.php' ?>" method="POST">
            <?php if($edit): ?>
            <input type="hidden" name="action" value="update"><input type="hidden" name="table" value="submission"><input type="hidden" name="id" value="<?= $edit['submission_id'] ?>">
            <?php endif; ?>
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Customer *</label>
                <select name="consumer_id" required>
                  <option value="">Select customer</option>
                  <?php $r=mysqli_query($conn,"SELECT consumer_id,name FROM Customer ORDER BY name"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['consumer_id']}'" . ($edit && $edit['consumer_id']==$row['consumer_id']?' selected':'') . ">{$row['name']}</option>"; ?>
                </select>
              </div>
              <div class="field-group"><label class="field-label">Device *</label>
                <select name="device_id" required>
                  <option value="">Select device</option>
                  <?php $r=mysqli_query($conn,"SELECT device_id,brand,model FROM Device ORDER BY brand"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['device_id']}'" . ($edit && $edit['device_id']==$row['device_id']?' selected':'') . ">{$row['brand']} {$row['model']}</option>"; ?>
                </select>
              </div>
              <div class="field-group"><label class="field-label">Collection Point *</label>
                <select name="point_id" required>
                  <option value="">Select collection point</option>
                  <?php $r=mysqli_query($conn,"SELECT point_id,name FROM Collection_Point ORDER BY name"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['point_id']}'" . ($edit && $edit['point_id']==$row['point_id']?' selected':'') . ">{$row['name']}</option>"; ?>
                </select>
              </div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Date *</label><input type="date" name="submission_date" value="<?= $edit['submission_date'] ?? '' ?>" required></div>
                <div class="field-group"><label class="field-label">Condition</label>
                  <select name="condition">
                    <?php foreach(['Good','Damaged','Broken'] as $c) echo "<option value='$c'" . ($edit && $edit['condition']==$c?' selected':'') . ">$c</option>"; ?>
                  </select>
                </div>
              </div>
              <div class="field-group"><label class="field-label">Pickup Address</label><textarea name="pickup_address" placeholder="Leave blank for in-person drop-off"><?= htmlspecialchars($edit['pickup_address'] ?? '') ?></textarea></div>
              <button type="submit"><?= $edit ? 'Save Changes' : 'Record Submission' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Submission Log</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Submission"))[0] ?> submissions</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Customer</th><th>Device</th><th>Point</th><th>Date</th><th>Condition</th><th>Actions</th></tr></thead>
            <tbody><?php
              $sql="SELECT s.submission_id,c.name,CONCAT(d.brand,' ',d.model) AS dev,cp.name AS pt,s.submission_date,s.`condition` FROM Submission s JOIN Customer c ON s.consumer_id=c.consumer_id JOIN Device d ON s.device_id=d.device_id JOIN Collection_Point cp ON s.point_id=cp.point_id ORDER BY s.submission_date DESC";
              $result=mysqli_query($conn,$sql);
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='7'>No submissions yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
                $bc=$row['condition']=='Good'?'badge-green':($row['condition']=='Broken'?'badge-red':'badge-amber');
            ?><tr>
                <td class="td-mono"><?= $row['submission_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['dev']) ?></td>
                <td style="color:var(--text-muted)"><?= htmlspecialchars($row['pt']) ?></td>
                <td class="td-mono"><?= $row['submission_date'] ?></td>
                <td><span class="badge <?= $bc ?>"><?= $row['condition'] ?></span></td>
                <td><div class="action-btns">
                  <a href="submission.php?edit=<?= $row['submission_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('submission',<?= $row['submission_id'] ?>,'Submission #<?= $row['submission_id'] ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Submissions Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
