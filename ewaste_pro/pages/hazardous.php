<?php
require_once '../php/db.php';
$active_page = 'hazardous';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Hazardous_Disposal WHERE disposal_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Hazardous Disposal — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Processing</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Hazardous Disposal</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Processing</div><h1>Hazardous Disposal</h1><p>Track certified disposal of hazardous e-waste materials</p></div></div>
    <div class="hazard-banner"><div class="hazard-banner-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><div class="hazard-banner-title">Restricted Section</div><div class="hazard-banner-text">All entries must be verified by an authorised officer before submission.</div></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Disposal record saved.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Disposal record updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Disposal record deleted.</div><?php endif; ?>
    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Disposal Record':'Record Disposal' ?></div><div class="panel-subtitle"><?= $edit?'Update hazardous disposal entry':'Log a new hazardous disposal event' ?></div></div><?php if($edit): ?><a href="hazardous.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_disposal.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="disposal"><input type="hidden" name="id" value="<?= $edit['disposal_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="form-row">
                <div class="field-group"><label class="field-label">Assignment ID *</label><input type="number" name="assignment_id" value="<?= $edit['assignment_id']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Device ID *</label><input type="number" name="device_id" value="<?= $edit['device_id']??'' ?>" required></div>
              </div>
              <div class="field-group"><label class="field-label">Recycler ID *</label><input type="number" name="recycle_id" value="<?= $edit['recycle_id']??'' ?>" required></div>
              <div class="field-group"><label class="field-label">Disposal Method</label><select name="method"><?php foreach(['Chemical Neutralization','Incineration','Secure Landfill','Encapsulation'] as $m) echo "<option value='$m'".($edit&&$edit['method']==$m?' selected':'').">$m</option>"; ?></select></div>
              <div class="field-group"><label class="field-label">Disposal Date *</label><input type="date" name="disposal_date" value="<?= $edit['disposal_date']??'' ?>" required></div>
              <div class="field-group"><label class="field-label">Certification Body</label><input type="text" name="certification_name" value="<?= htmlspecialchars($edit['certification_name']??'') ?>" placeholder="e.g. EPA Pakistan"></div>
              <div class="field-group"><label class="checkbox-row"><input type="checkbox" name="certified_disposal" value="1" <?= $edit&&$edit['certified_disposal']?'checked':'' ?>><span>Certified disposal confirmed</span></label></div>
              <button type="submit" style="background:var(--amber);"><?= $edit?'Save Changes':'Save Disposal Record' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Disposal Records</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Hazardous_Disposal"))[0] ?> records</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Device</th><th>Method</th><th>Date</th><th>Certified</th><th>Actions</th></tr></thead>
            <tbody><?php
              $sql="SELECT hd.disposal_id,CONCAT(d.brand,' ',d.model) AS dev,hd.method,hd.disposal_date,hd.certified_disposal FROM Hazardous_Disposal hd JOIN Device d ON hd.device_id=d.device_id ORDER BY hd.disposal_date DESC";
              $result=mysqli_query($conn,$sql);
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='6'>No disposal records yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
                $cert=$row['certified_disposal']?"<span class='badge badge-green'>Certified</span>":"<span class='badge badge-red'>Uncertified</span>";
            ?><tr>
                <td class="td-mono"><?= $row['disposal_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['dev']) ?></td>
                <td><span class="badge badge-amber"><?= $row['method'] ?></span></td>
                <td class="td-mono"><?= $row['disposal_date'] ?></td>
                <td><?= $cert ?></td>
                <td><div class="action-btns">
                  <a href="hazardous.php?edit=<?= $row['disposal_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('disposal',<?= $row['disposal_id'] ?>,'Disposal #<?= $row['disposal_id'] ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Hazardous Disposal Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
