<?php
require_once '../php/db.php';
$active_page = 'recovery';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Material_Recovery WHERE recovery_id=$eid"));}
$tv=mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(market_value_pkr),0) FROM Material_Recovery"))[0]??0;
$tq=mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(quantity_recovered),2) FROM Material_Recovery"))[0]??0;
$tr=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Material_Recovery"))[0]??0;
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Material Recovery — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Analytics</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Material Recovery</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Analytics</div><h1>Material Recovery</h1><p>Log and monitor materials recovered from e-waste processing</p></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Recovery logged.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Recovery updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Recovery record deleted.</div><?php endif; ?>

    <div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Total Value (PKR)</div><div class="kpi-value"><?=number_format($tv)?></div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Total Quantity (g)</div><div class="kpi-value"><?=number_format($tq)?></div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Recovery Records</div><div class="kpi-value"><?=$tr?></div></div>
    </div>

    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Recovery':'Log Recovery' ?></div><div class="panel-subtitle"><?= $edit?'Update recovery record':'Record a new material recovery event' ?></div></div><?php if($edit): ?><a href="recovery.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_recovery.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="recovery"><input type="hidden" name="id" value="<?= $edit['recovery_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="form-row">
                <div class="field-group"><label class="field-label">Assignment ID *</label><input type="number" name="assignment_id" value="<?= $edit['assignment_id']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Device ID *</label><input type="number" name="device_id" value="<?= $edit['device_id']??'' ?>" required></div>
              </div>
              <div class="field-group"><label class="field-label">Recycler ID *</label><input type="number" name="recycle_id" value="<?= $edit['recycle_id']??'' ?>" required></div>
              <div class="field-group"><label class="field-label">Material Name *</label><input type="text" name="material_name" value="<?= htmlspecialchars($edit['material_name']??'') ?>" placeholder="e.g. Gold, Copper" required></div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Quantity (g) *</label><input type="number" name="quantity_recovered" step="0.01" value="<?= $edit['quantity_recovered']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Value (PKR) *</label><input type="number" name="market_value_pkr" step="0.01" value="<?= $edit['market_value_pkr']??'' ?>" required></div>
              </div>
              <div class="field-group"><label class="field-label">Recovery Date *</label><input type="date" name="recovery_date" value="<?= $edit['recovery_date']??'' ?>" required></div>
              <button type="submit"><?= $edit?'Save Changes':'Log Recovery' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Recovery Log</div><div class="panel-subtitle"><?= $tr ?> entries</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Material</th><th>Quantity (g)</th><th>Value (PKR)</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody><?php
              $result=mysqli_query($conn,"SELECT * FROM Material_Recovery ORDER BY recovery_date DESC");
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='6'>No records yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
            ?><tr>
                <td class="td-mono"><?= $row['recovery_id'] ?></td>
                <td><span class="badge badge-green"><?= htmlspecialchars($row['material_name']) ?></span></td>
                <td class="td-mono"><?= $row['quantity_recovered'] ?></td>
                <td class="td-mono"><?= number_format($row['market_value_pkr']) ?></td>
                <td class="td-mono"><?= $row['recovery_date'] ?></td>
                <td><div class="action-btns">
                  <a href="recovery.php?edit=<?= $row['recovery_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('recovery',<?= $row['recovery_id'] ?>,'<?= htmlspecialchars($row['material_name']) ?> #<?= $row['recovery_id'] ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Recovery Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
