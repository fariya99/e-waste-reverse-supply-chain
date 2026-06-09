<?php
require_once '../php/db.php';
$active_page = 'sorting_centers';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Sorting_Center WHERE center_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Sorting Centers — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Processing</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Sorting Centers</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Processing</div><h1>Sorting Centers</h1><p>Manage recycling and sorting facilities</p></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Center added.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Center updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Center deleted.</div><?php endif; ?>
    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Center':'Add Center' ?></div><div class="panel-subtitle"><?= $edit?'Update facility details':'Register a new recycling facility' ?></div></div><?php if($edit): ?><a href="sorting_center.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_center.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="center"><input type="hidden" name="id" value="<?= $edit['center_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Center Name *</label><input type="text" name="name" value="<?= htmlspecialchars($edit['name']??'') ?>" placeholder="e.g. TechRecycle Karachi" required></div>
              <div class="field-group"><label class="field-label">Location</label><input type="text" name="location" value="<?= htmlspecialchars($edit['location']??'') ?>" placeholder="Full address"></div>
              <div class="field-group"><label class="field-label">Specialization</label><input type="text" name="specialization" value="<?= htmlspecialchars($edit['specialization']??'') ?>" placeholder="e.g. Mobile Phones & Laptops"></div>
              <button type="submit"><?= $edit?'Save Changes':'Add Center' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Registered Centers</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Sorting_Center"))[0] ?> facilities</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Name</th><th>Location</th><th>Specialization</th><th>Actions</th></tr></thead>
            <tbody><?php
              $result=mysqli_query($conn,"SELECT * FROM Sorting_Center ORDER BY center_id");
              if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='5'>No centers yet.</td></tr>";
              while($row=mysqli_fetch_assoc($result)):
            ?><tr>
                <td class="td-mono"><?= $row['center_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['name']) ?></td>
                <td style="color:var(--text-muted)"><?= htmlspecialchars($row['location']) ?></td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($row['specialization']) ?></span></td>
                <td><div class="action-btns">
                  <a href="sorting_center.php?edit=<?= $row['center_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('center',<?= $row['center_id'] ?>,'<?= addslashes(htmlspecialchars($row['name'])) ?>')">Delete</button>
                </div></td>
              </tr><?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Sorting Centers Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
