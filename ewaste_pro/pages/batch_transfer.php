<?php
require_once '../php/db.php';
$active_page = 'batch_transfer';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Batch_Transfer WHERE batch_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Batch Transfer — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Logistics</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Batch Transfer</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Logistics</div><h1>Batch Transfer</h1><p>Record device batch movements to recycling centers</p></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Transfer recorded.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Transfer updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Transfer deleted.</div><?php endif; ?>
    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Transfer':'New Transfer' ?></div><div class="panel-subtitle"><?= $edit?'Update batch transfer':'Record a device batch movement' ?></div></div><?php if($edit): ?><a href="batch_transfer.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_batch.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="batch"><input type="hidden" name="id" value="<?= $edit['batch_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Source Collection Point *</label><select name="point_id" required><option value="">Select</option><?php $r=mysqli_query($conn,"SELECT point_id,name FROM Collection_Point ORDER BY name"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['point_id']}'" . ($edit&&$edit['point_id']==$row['point_id']?' selected':'') . ">{$row['name']}</option>"; ?></select></div>
              <div class="field-group"><label class="field-label">Destination Recycling Center *</label><select name="center_id" required><option value="">Select</option><?php $r=mysqli_query($conn,"SELECT center_id,name FROM Sorting_Center ORDER BY name"); while($row=mysqli_fetch_assoc($r)) echo "<option value='{$row['center_id']}'" . ($edit&&$edit['center_id']==$row['center_id']?' selected':'') . ">{$row['name']}</option>"; ?></select></div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Transfer Date *</label><input type="date" name="transfer_date" value="<?= $edit['transfer_date']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Device Count *</label><input type="number" name="device_count" value="<?= $edit['device_count']??'' ?>" placeholder="20" required></div>
              </div>
              <button type="submit"><?= $edit?'Save Changes':'Record Transfer' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Transfer Log</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Batch_Transfer"))[0] ?> transfers</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>From</th><th>To</th><th>Date</th><th>Devices</th><th>Actions</th></tr></thead>
            <tbody><?php
              $result=mysqli_query($conn,"SELECT bt.batch_id,cp.name AS fp,sc.name AS tc,bt.transfer_date,bt.device_count FROM Batch_Transfer bt JOIN Collection_Point cp ON bt.point_id=cp.point_id JOIN Sorting_Center sc ON bt.center_id=sc.center_id ORDER BY bt.transfer_date DESC");
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='6'>No transfers yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
            ?><tr>
                <td class="td-mono"><?= $row['batch_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['fp']) ?></td>
                <td style="color:var(--text-muted)"><?= htmlspecialchars($row['tc']) ?></td>
                <td class="td-mono"><?= $row['transfer_date'] ?></td>
                <td><span class="badge badge-blue"><?= $row['device_count'] ?></span></td>
                <td><div class="action-btns">
                  <a href="batch_transfer.php?edit=<?= $row['batch_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('batch',<?= $row['batch_id'] ?>,'Transfer #<?= $row['batch_id'] ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Batch Transfer Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
