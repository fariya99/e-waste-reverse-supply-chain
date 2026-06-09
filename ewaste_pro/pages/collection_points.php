<?php
require_once '../php/db.php';
$active_page = 'collection_points';
$edit = null;
if(isset($_GET['edit'])){$eid=(int)$_GET['edit'];$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Collection_Point WHERE point_id=$eid"));}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Collection Points — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Logistics</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Collection Points</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Logistics</div><h1>Collection Points</h1><p>Manage e-waste drop-off locations and monitor capacity</p></div></div>

    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Collection point added.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>Collection point updated.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Collection point deleted.</div><?php endif; ?>

    <div class="col-grid">
      <div>
        <div class="panel">
          <div class="panel-header"><div><div class="panel-title"><?= $edit ? 'Edit Location' : 'Add Location' ?></div><div class="panel-subtitle"><?= $edit ? 'Update collection point' : 'Register a new drop-off location' ?></div></div><?php if($edit): ?><a href="collection_points.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?></div>
          <div class="panel-body">
            <form action="<?= $edit ? '../php/crud.php' : '../php/insert_collection_point.php' ?>" method="POST">
              <?php if($edit): ?>
              <input type="hidden" name="action" value="update"><input type="hidden" name="table" value="collection_point"><input type="hidden" name="id" value="<?= $edit['point_id'] ?>">
              <?php endif; ?>
              <div class="form-grid">
                <div class="field-group"><label class="field-label">Name *</label><input type="text" name="name" value="<?= htmlspecialchars($edit['name'] ?? '') ?>" placeholder="e.g. Green Drop Karachi" required></div>
                <div class="field-group"><label class="field-label">Address</label><input type="text" name="location" value="<?= htmlspecialchars($edit['location'] ?? '') ?>" placeholder="Full address"></div>
                <div class="field-group"><label class="field-label">Type</label>
                  <select name="type">
                    <?php foreach(['Center','Drop-box','Mobile Unit'] as $t) echo "<option value='$t'".($edit && $edit['type']==$t?' selected':'').">$t</option>"; ?>
                  </select>
                </div>
                <div class="form-row">
                  <div class="field-group"><label class="field-label">Capacity</label><input type="number" name="capacity" value="<?= $edit['capacity'] ?? '' ?>" placeholder="100"></div>
                  <?php if($edit): ?><div class="field-group"><label class="field-label">Current Load</label><input type="number" name="current_load" value="<?= $edit['current_load'] ?? 0 ?>"></div><?php endif; ?>
                </div>
                <button type="submit"><?= $edit ? 'Save Changes' : 'Add Location' ?></button>
              </div>
            </form>
          </div>
        </div>
        <div class="panel">
          <div class="panel-header"><div class="panel-title">Overloaded Locations</div></div>
          <div class="panel-body-flush table-wrap">
            <table>
              <thead><tr><th>Location</th><th>Load</th><th>Status</th></tr></thead>
              <tbody><?php
                $res=mysqli_query($conn,"SELECT name,capacity,current_load FROM Collection_Point WHERE current_load > capacity*0.8 ORDER BY current_load/capacity DESC");
                if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='3'>All locations within safe capacity.</td></tr>";
                while($r=mysqli_fetch_assoc($res)){$pct=round(($r['current_load']/$r['capacity'])*100);$bc=$pct>=90?'badge-red':'badge-amber';echo "<tr><td class='td-primary'>{$r['name']}</td><td class='td-mono'>{$r['current_load']}/{$r['capacity']}</td><td><span class='badge {$bc}'>{$pct}%</span></td></tr>";}
              ?></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">All Collection Points</div><div class="panel-subtitle">Capacity utilisation</div></div></div>
        <div class="panel-body">
          <div class="cp-grid">
            <?php
              $result=mysqli_query($conn,"SELECT * FROM Collection_Point ORDER BY point_id");
              if(mysqli_num_rows($result)==0) echo "<p style='color:var(--text-muted);font-size:13px;'>No collection points registered.</p>";
              while($row=mysqli_fetch_assoc($result)){
                $pct=$row['capacity']>0?round(($row['current_load']/$row['capacity'])*100):0;
                $cls=$pct>=90?'cp-crit':($pct>=80?'cp-warn':'cp-ok');
                $fc=$pct>=90?'danger':($pct>=80?'warn':'');
                echo "<div class='cp-card {$cls}'>
                  <div style='display:flex;justify-content:space-between;align-items:flex-start;'>
                    <div><div class='cp-name'>".htmlspecialchars($row['name'])."</div><div class='cp-loc'>".htmlspecialchars($row['location'])."</div></div>
                    <div class='action-btns' style='flex-shrink:0;'>
                      <a href='collection_points.php?edit={$row['point_id']}' class='btn-edit'>Edit</a>
                      <button class='btn-del' onclick=\"confirmDelete('collection_point',{$row['point_id']},'".addslashes(htmlspecialchars($row['name']))."')\">Del</button>
                    </div>
                  </div>
                  <div class='cp-meta'><span class='cp-meta-label'>Type</span><span class='cp-meta-value'>{$row['type']}</span></div>
                  <div class='cp-meta'><span class='cp-meta-label'>Load</span><span class='cp-meta-value'>{$row['current_load']} / {$row['capacity']}</span></div>
                  <div class='progress-track'><div class='progress-fill {$fc}' style='width:{$pct}%'></div></div>
                  <div style='text-align:right;font-size:10.5px;color:var(--text-muted);margin-top:4px;font-family:var(--font-mono)'>{$pct}% utilised</div>
                </div>";
              }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Collection Points Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
