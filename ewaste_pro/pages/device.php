<?php
require_once '../php/db.php';
$active_page = 'devices';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Device WHERE device_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Devices — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Data Entry</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Devices</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Data Entry</div><h1>Device Registry</h1><p>Register and manage electronic devices submitted for recycling</p></div></div>

    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Device registered successfully.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Device updated successfully.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Device deleted.</div><?php endif; ?>

    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit ? 'Edit Device' : 'Register Device' ?></div><div class="panel-subtitle"><?= $edit ? 'Update device details' : 'Add a new e-waste device' ?></div></div><?php if($edit): ?><a href="device.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <?php
          $cats = ['Mobile Phone','Laptop','Television','Refrigerator','Printer','Computer','Tablet','Microwave','Washing Machine','Other'];
          if($edit):
          ?>
          <form action="../php/crud.php" method="POST">
            <input type="hidden" name="action" value="update"><input type="hidden" name="table" value="device"><input type="hidden" name="id" value="<?= $edit['device_id'] ?>">
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Category *</label><select name="category" required><?php foreach($cats as $c) echo "<option value='$c'".($edit['category']==$c?' selected':'').">$c</option>"; ?></select></div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Brand</label><input type="text" name="brand" value="<?= htmlspecialchars($edit['brand']) ?>"></div>
                <div class="field-group"><label class="field-label">Model</label><input type="text" name="model" value="<?= htmlspecialchars($edit['model']) ?>"></div>
              </div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Year</label><input type="number" name="manufacture_year" value="<?= $edit['manufacture_year'] ?>" min="1990" max="2025"></div>
                <div class="field-group"><label class="field-label">Weight (kg)</label><input type="number" name="weight_kg" step="0.01" value="<?= $edit['weight_kg'] ?>"></div>
              </div>
              <div class="field-group"><label class="checkbox-row"><input type="checkbox" name="hazardous_material" value="1" <?= $edit['hazardous_material']?'checked':'' ?>><span>Contains hazardous materials</span></label></div>
              <button type="submit">Save Changes</button>
            </div>
          </form>
          <?php else: ?>
          <form action="../php/insert_device.php" method="POST">
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Category *</label><select name="category" required><option value="">Select category</option><?php foreach($cats as $c) echo "<option value='$c'>$c</option>"; ?></select></div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Brand</label><input type="text" name="brand" placeholder="e.g. Dell"></div>
                <div class="field-group"><label class="field-label">Model</label><input type="text" name="model" placeholder="e.g. Inspiron 15"></div>
              </div>
              <div class="form-row">
                <div class="field-group"><label class="field-label">Manufacture Year</label><input type="number" name="manufacture_year" placeholder="2018" min="1990" max="2025"></div>
                <div class="field-group"><label class="field-label">Weight (kg)</label><input type="number" name="weight_kg" step="0.01" placeholder="1.50"></div>
              </div>
              <div class="field-group"><label class="checkbox-row"><input type="checkbox" name="hazardous_material" value="1"><span>Contains hazardous materials</span></label></div>
              <button type="submit">Register Device</button>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Device Inventory</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Device"))[0] ?> devices</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Category</th><th>Brand / Model</th><th>Year</th><th>Weight</th><th>Hazardous</th><th>Actions</th></tr></thead>
            <tbody><?php
              $result=mysqli_query($conn,"SELECT * FROM Device ORDER BY device_id DESC");
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='7'>No devices yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
                $hz=$row['hazardous_material']?"<span class='badge badge-red'>Yes</span>":"<span class='badge badge-green'>No</span>";
            ?><tr>
                <td class="td-mono"><?= $row['device_id'] ?></td>
                <td><span class="badge badge-gray"><?= $row['category'] ?></span></td>
                <td><span class="td-primary"><?= htmlspecialchars($row['brand']) ?></span> <span style="color:var(--text-muted)"><?= htmlspecialchars($row['model']) ?></span></td>
                <td class="td-mono"><?= $row['manufacture_year'] ?></td>
                <td class="td-mono"><?= $row['weight_kg'] ?> kg</td>
                <td><?= $hz ?></td>
                <td><div class="action-btns">
                  <a href="device.php?edit=<?= $row['device_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('device',<?= $row['device_id'] ?>,'<?= addslashes(htmlspecialchars($row['brand'].' '.$row['model'])) ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Devices Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
