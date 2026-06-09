<?php
require_once '../php/db.php';
$active_page = 'carbon';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Carbon_Credit_Log WHERE credit_id=$eid"));}
$tc=mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(credits),2) FROM Carbon_Credit_Log"))[0]??0;
$te=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Carbon_Credit_Log"))[0]??0;
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Carbon Credits — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Analytics</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Carbon Credits</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Analytics</div><h1>Carbon Credits</h1><p>Monitor carbon credits generated through recycling activities</p></div></div>
    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Credit entry added.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Credit entry updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Credit entry deleted.</div><?php endif; ?>

    <div class="kpi-grid" style="grid-template-columns:repeat(2,1fr);max-width:500px;margin-bottom:24px;">
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Total Credits</div><div class="kpi-value"><?=$tc?></div><div class="kpi-sub">Carbon credits earned</div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Log Entries</div><div class="kpi-value"><?=$te?></div><div class="kpi-sub">Total actions recorded</div></div>
    </div>

    <div class="col-grid">
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title"><?= $edit?'Edit Credit Entry':'Add Credit Entry' ?></div><div class="panel-subtitle"><?= $edit?'Update carbon credit log':'Log a new carbon credit event' ?></div></div><?php if($edit): ?><a href="carbon.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
        <div class="panel-body">
          <form action="<?= $edit?'../php/crud.php':'../php/insert_carbon.php' ?>" method="POST">
            <?php if($edit): ?><input type="hidden" name="action" value="update"><input type="hidden" name="table" value="carbon"><input type="hidden" name="id" value="<?= $edit['credit_id'] ?>"><?php endif; ?>
            <div class="form-grid">
              <div class="form-row">
                <div class="field-group"><label class="field-label">Recycler ID *</label><input type="number" name="recycle_id" value="<?= $edit['recycle_id']??'' ?>" required></div>
                <div class="field-group"><label class="field-label">Recorded ID *</label><input type="number" name="recorded_id" value="<?= $edit['recorded_id']??'' ?>" required></div>
              </div>
              <div class="field-group"><label class="field-label">Credits Earned *</label><input type="number" name="credits" step="0.01" value="<?= $edit['credits']??'' ?>" placeholder="e.g. 12.50" required></div>
              <div class="field-group"><label class="field-label">Action Description *</label><input type="text" name="action" value="<?= htmlspecialchars($edit['action']??'') ?>" placeholder="e.g. Material Recovery - Gold" required></div>
              <button type="submit"><?= $edit?'Save Changes':'Add Credit Entry' ?></button>
            </div>
          </form>
        </div>
      </div>
      <div>
        <div class="panel">
          <div class="panel-header"><div><div class="panel-title">Credits by Center</div><div class="panel-subtitle">Aggregated per recycling facility</div></div></div>
          <div class="panel-body-flush table-wrap">
            <table>
              <thead><tr><th>Recycling Center</th><th>Total Credits</th><th>Actions</th></tr></thead>
              <tbody><?php
                $result=mysqli_query($conn,"SELECT sc.name,SUM(cc.credits) AS total,COUNT(cc.credit_id) AS cnt FROM Carbon_Credit_Log cc JOIN Sorting_Center sc ON cc.recycle_id=sc.center_id GROUP BY sc.name ORDER BY total DESC");
                if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='3'>No credit data yet.</td></tr>";
                while($row=mysqli_fetch_assoc($result)) echo "<tr><td class='td-primary'>".htmlspecialchars($row['name'])."</td><td><span class='badge badge-green'>{$row['total']}</span></td><td class='td-mono'>{$row['cnt']}</td></tr>";
              ?></tbody>
            </table>
          </div>
        </div>
        <div class="panel">
          <div class="panel-header"><div><div class="panel-title">Credit Log</div><div class="panel-subtitle">All entries</div></div></div>
          <div class="panel-body-flush table-wrap">
            <table>
              <thead><tr><th>#</th><th>Credits</th><th>Action</th><th>Actions</th></tr></thead>
              <tbody><?php
                $result=mysqli_query($conn,"SELECT * FROM Carbon_Credit_Log ORDER BY timestamp DESC");
                if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='4'>No entries yet.</td></tr>";
                while($row=mysqli_fetch_assoc($result)):
              ?><tr>
                  <td class="td-mono"><?= $row['credit_id'] ?></td>
                  <td><span class="badge badge-green"><?= $row['credits'] ?></span></td>
                  <td style="color:var(--text-secondary);font-size:12px"><?= htmlspecialchars($row['action']) ?></td>
                  <td><div class="action-btns">
                    <a href="carbon.php?edit=<?= $row['credit_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                    <button class="btn-del" onclick="confirmDelete('carbon',<?= $row['credit_id'] ?>,'Credit #<?= $row['credit_id'] ?>')">Delete</button>
                  </div></td>
                </tr><?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Carbon Credits Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
