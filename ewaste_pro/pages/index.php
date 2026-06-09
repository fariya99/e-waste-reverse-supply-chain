<?php
require_once '../php/db.php';
$active_page = 'dashboard';
$tc = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Customer"))[0];
$td = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Device"))[0];
$ts = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Submission"))[0];
$tv = mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(market_value_pkr),0) FROM Material_Recovery"))[0] ?? 0;
$tcc= mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(credits),1) FROM Carbon_Credit_Log"))[0] ?? 0;
$tb = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Batch_Transfer"))[0];
$th = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Hazardous_Disposal WHERE certified_disposal=1"))[0];
$ta = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Sorting_Assignment"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Dashboard — E-Waste RSCM</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar">
    <div class="topbar-left">
      <div class="breadcrumb">
        <span>E-Waste RSCM</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Dashboard</span>
      </div>
    </div>
    <div class="topbar-right">
      <span class="topbar-meta"><?= date('d M Y') ?></span>
      <div class="topbar-avatar">AD</div>
    </div>
  </div>

  <div class="page-content">
    <div class="page-header">
      <div class="page-header-left">
        <div class="page-tag">Overview</div>
        <h1>System Dashboard</h1>
        <p>Real-time overview of the E-Waste Reverse Supply Chain</p>
      </div>
      <a href="reports.php" class="btn btn-dark btn-sm">View Full Reports</a>
    </div>

    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-card-accent"></div>
        <div class="kpi-header">
          <div class="kpi-label">Total Customers</div>
          <div class="kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
        </div>
        <div class="kpi-value"><?= $tc ?></div>
        <div class="kpi-sub">Registered consumers</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-accent"></div>
        <div class="kpi-header">
          <div class="kpi-label">Devices Submitted</div>
          <div class="kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          </div>
        </div>
        <div class="kpi-value"><?= $td ?></div>
        <div class="kpi-sub"><?= $ts ?> total submissions</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-accent"></div>
        <div class="kpi-header">
          <div class="kpi-label">Recovery Value</div>
          <div class="kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </div>
        </div>
        <div class="kpi-value"><?= number_format($tv) ?></div>
        <div class="kpi-sub">PKR from materials</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-accent"></div>
        <div class="kpi-header">
          <div class="kpi-label">Carbon Credits</div>
          <div class="kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
        </div>
        <div class="kpi-value"><?= $tcc ?></div>
        <div class="kpi-sub">Total credits earned</div>
      </div>
    </div>

    <div class="col-grid">
      <div>
        <div class="panel">
          <div class="panel-header">
            <div>
              <div class="panel-title">System Metrics</div>
              <div class="panel-subtitle">Operational summary across all modules</div>
            </div>
          </div>
          <div class="panel-body-flush">
            <table>
              <tbody>
                <tr><td class="td-primary">Batch Transfers Completed</td><td><span class="badge badge-green"><?= $tb ?></span></td></tr>
                <tr><td class="td-primary">Certified Hazardous Disposals</td><td><span class="badge badge-amber"><?= $th ?></span></td></tr>
                <tr><td class="td-primary">Sorting Assignments</td><td><span class="badge badge-blue"><?= $ta ?></span></td></tr>
                <tr><td class="td-primary">Total Submissions</td><td><span class="badge badge-gray"><?= $ts ?></span></td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel">
          <div class="panel-header">
            <div class="panel-title">Assignment Outcomes</div>
          </div>
          <div class="panel-body">
            <?php
              $res = mysqli_query($conn,"SELECT outcome, COUNT(*) as total FROM Sorting_Assignment GROUP BY outcome ORDER BY total DESC");
              $all = mysqli_fetch_all($res, MYSQLI_ASSOC);
              $grand = array_sum(array_column($all,'total'));
              foreach($all as $row) {
                $pct = $grand > 0 ? round(($row['total']/$grand)*100) : 0;
                $fc  = $row['outcome']=='Recycled' ? '' : ($row['outcome']=='Disposed' ? 'danger' : 'warn');
                echo "<div style='margin-bottom:16px;'>
                  <div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;'>
                    <span style='font-size:12.5px;font-weight:500;color:var(--text-primary);'>{$row['outcome']}</span>
                    <span style='font-size:11px;color:var(--text-muted);font-family:var(--font-mono);'>{$row['total']} &nbsp; {$pct}%</span>
                  </div>
                  <div class='progress-track'><div class='progress-fill {$fc}' style='width:{$pct}%'></div></div>
                </div>";
              }
              if(empty($all)) echo "<p style='color:var(--text-muted);font-size:13px;'>No data available.</p>";
            ?>
          </div>
        </div>
      </div>

      <div>
        <div class="panel">
          <div class="panel-header">
            <div>
              <div class="panel-title">Recent Submissions</div>
              <div class="panel-subtitle">Latest device submissions across all collection points</div>
            </div>
            <a href="submission.php" class="btn btn-ghost btn-sm">View All</a>
          </div>
          <div class="panel-body-flush table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Customer</th>
                  <th>Device</th>
                  <th>Collection Point</th>
                  <th>Date</th>
                  <th>Condition</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $res = mysqli_query($conn,"SELECT c.name,CONCAT(d.brand,' ',d.model) AS dev,cp.name AS pt,s.submission_date,s.`condition` FROM Submission s JOIN Customer c ON s.consumer_id=c.consumer_id JOIN Device d ON s.device_id=d.device_id JOIN Collection_Point cp ON s.point_id=cp.point_id ORDER BY s.submission_date DESC LIMIT 8");
                  if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='5'>No submissions recorded yet.</td></tr>";
                  while($r=mysqli_fetch_assoc($res)){
                    $bc=$r['condition']=='Good'?'badge-green':($r['condition']=='Broken'?'badge-red':'badge-amber');
                    echo "<tr>
                      <td class='td-primary'>{$r['name']}</td>
                      <td>{$r['dev']}</td>
                      <td style='color:var(--text-muted)'>{$r['pt']}</td>
                      <td class='td-mono'>{$r['submission_date']}</td>
                      <td><span class='badge {$bc}'>{$r['condition']}</span></td>
                    </tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel">
          <div class="panel-header">
            <div>
              <div class="panel-title">Collection Point Load Status</div>
              <div class="panel-subtitle">Current capacity utilisation</div>
            </div>
          </div>
          <div class="panel-body-flush table-wrap">
            <table>
              <thead><tr><th>Location</th><th>Type</th><th>Load</th><th>Utilisation</th></tr></thead>
              <tbody>
                <?php
                  $res = mysqli_query($conn,"SELECT name,type,capacity,current_load FROM Collection_Point ORDER BY current_load/capacity DESC");
                  if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='4'>No collection points found.</td></tr>";
                  while($r=mysqli_fetch_assoc($res)){
                    $pct = $r['capacity']>0 ? round(($r['current_load']/$r['capacity'])*100) : 0;
                    $bc  = $pct>=90?'badge-red':($pct>=80?'badge-amber':'badge-green');
                    echo "<tr>
                      <td class='td-primary'>{$r['name']}</td>
                      <td><span class='badge badge-gray'>{$r['type']}</span></td>
                      <td class='td-mono'>{$r['current_load']} / {$r['capacity']}</td>
                      <td><span class='badge {$bc}'>{$pct}%</span></td>
                    </tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="page-footer">
    <span>E-Waste Reverse Supply Chain Management System &copy; <?= date('Y') ?></span>
    <span class="footer-mono">v1.0.0</span>
  </div>
</div>
</body>
</html>
