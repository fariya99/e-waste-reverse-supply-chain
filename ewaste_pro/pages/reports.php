<?php require_once '../php/db.php'; $active_page = 'reports'; ?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Reports — E-Waste RSCM</title><link rel="stylesheet" href="../css/style.css"></head>
<body><?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar"><div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Analytics</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Reports</span></div></div><div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div></div>
  <div class="page-content">
    <div class="page-header">
      <div class="page-header-left"><div class="page-tag">Analytics</div><h1>System Reports</h1><p>Comprehensive data reports across all operational modules</p></div>
    </div>

    <!-- Summary KPIs -->
    <?php
      $tc=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Customer"))[0];
      $td=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Device"))[0];
      $ts=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Submission"))[0];
      $tb=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Batch_Transfer"))[0];
      $ta=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Sorting_Assignment"))[0];
      $th=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Hazardous_Disposal"))[0];
      $tv=mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(market_value_pkr),2) FROM Material_Recovery"))[0]??0;
      $tcc=mysqli_fetch_row(mysqli_query($conn,"SELECT ROUND(SUM(credits),2) FROM Carbon_Credit_Log"))[0]??0;
    ?>
    <div class="kpi-grid" style="margin-bottom:28px;">
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Customers</div><div class="kpi-value"><?=$tc?></div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Devices</div><div class="kpi-value"><?=$td?></div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Assignments</div><div class="kpi-value"><?=$ta?></div></div>
      <div class="kpi-card"><div class="kpi-card-accent"></div><div class="kpi-label" style="margin-bottom:8px">Carbon Credits</div><div class="kpi-value"><?=$tcc?></div></div>
    </div>

    <!-- Report 1 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 1 — Customer Submission Summary</div>
        <div class="report-block-count"><?=$ts?> records</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Customer</th><th>Device</th><th>Collection Point</th><th>Date</th><th>Condition</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT c.name,CONCAT(d.brand,' ',d.model) AS dev,cp.name AS pt,s.submission_date,s.`condition` FROM Submission s JOIN Customer c ON s.consumer_id=c.consumer_id JOIN Device d ON s.device_id=d.device_id JOIN Collection_Point cp ON s.point_id=cp.point_id ORDER BY s.submission_date DESC");
          if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='5'>No data.</td></tr>";
          while($r=mysqli_fetch_assoc($res)){$bc=$r['condition']=='Good'?'badge-green':($r['condition']=='Broken'?'badge-red':'badge-amber');echo "<tr><td class='td-primary'>{$r['name']}</td><td>{$r['dev']}</td><td style='color:var(--text-muted)'>{$r['pt']}</td><td class='td-mono'>{$r['submission_date']}</td><td><span class='badge {$bc}'>{$r['condition']}</span></td></tr>";}
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 2 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 2 — Collection Point Utilisation</div>
        <div class="report-block-count"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Collection_Point"))[0] ?> locations</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Location</th><th>Type</th><th>Capacity</th><th>Current Load</th><th>Utilisation</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT name,type,capacity,current_load,CONCAT(ROUND((current_load/capacity)*100),'%') AS pct FROM Collection_Point ORDER BY current_load/capacity DESC");
          while($r=mysqli_fetch_assoc($res)){$p=intval($r['pct']);$bc=$p>=90?'badge-red':($p>=80?'badge-amber':'badge-green');echo "<tr><td class='td-primary'>{$r['name']}</td><td><span class='badge badge-gray'>{$r['type']}</span></td><td class='td-mono'>{$r['capacity']}</td><td class='td-mono'>{$r['current_load']}</td><td><span class='badge {$bc}'>{$r['pct']}</span></td></tr>";}
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 3 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 3 — Assignments per Recycling Center</div>
        <div class="report-block-count"><?=$ta?> assignments</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Recycling Center</th><th>Specialization</th><th>Total Assigned</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT sc.name,sc.specialization,COUNT(sa.assignment_id) AS total FROM Sorting_Center sc LEFT JOIN Sorting_Assignment sa ON sc.center_id=sa.center_id GROUP BY sc.name,sc.specialization ORDER BY total DESC");
          while($r=mysqli_fetch_assoc($res)) echo "<tr><td class='td-primary'>{$r['name']}</td><td><span class='badge badge-blue'>{$r['specialization']}</span></td><td><span class='badge badge-green'>{$r['total']}</span></td></tr>";
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 4 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 4 — Hazardous Device Disposal Status</div>
        <div class="report-block-count"><?=$th?> disposal records</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Device ID</th><th>Brand</th><th>Model</th><th>Category</th><th>Disposal Method</th><th>Certified</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT d.device_id,d.brand,d.model,d.category,COALESCE(hd.method,'Not Disposed') AS method,CASE WHEN hd.certified_disposal=1 THEN 'Yes' WHEN hd.certified_disposal=0 THEN 'No' ELSE 'Pending' END AS certified FROM Device d LEFT JOIN Hazardous_Disposal hd ON d.device_id=hd.device_id WHERE d.hazardous_material=TRUE");
          if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='6'>No hazardous devices found.</td></tr>";
          while($r=mysqli_fetch_assoc($res)){
            $cc=$r['certified']=='Yes'?'badge-green':($r['certified']=='No'?'badge-red':'badge-amber');
            $mc=$r['method']=='Not Disposed'?'badge-red':'badge-amber';
            echo "<tr><td class='td-mono'>{$r['device_id']}</td><td class='td-primary'>{$r['brand']}</td><td>{$r['model']}</td><td><span class='badge badge-gray'>{$r['category']}</span></td><td><span class='badge {$mc}'>{$r['method']}</span></td><td><span class='badge {$cc}'>{$r['certified']}</span></td></tr>";
          }
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 5 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 5 — Material Recovery by Recycler</div>
        <div class="report-block-count">PKR <?= number_format($tv) ?> total value</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Recycling Center</th><th>Material</th><th>Quantity (g)</th><th>Value (PKR)</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT sc.name,mr.material_name,SUM(mr.quantity_recovered) AS qty,SUM(mr.market_value_pkr) AS val FROM Material_Recovery mr JOIN Sorting_Center sc ON mr.recycle_id=sc.center_id GROUP BY sc.name,mr.material_name ORDER BY val DESC");
          if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='4'>No recovery data.</td></tr>";
          while($r=mysqli_fetch_assoc($res)) echo "<tr><td class='td-primary'>{$r['name']}</td><td><span class='badge badge-green'>{$r['material_name']}</span></td><td class='td-mono'>{$r['qty']}</td><td class='td-mono'>".number_format($r['val'])."</td></tr>";
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 6 -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 6 — Carbon Credits per Center</div>
        <div class="report-block-count"><?=$tcc?> total credits</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Recycling Center</th><th>Total Credits</th><th>Actions</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT sc.name,SUM(cc.credits) AS total,COUNT(cc.credit_id) AS actions FROM Carbon_Credit_Log cc JOIN Sorting_Center sc ON cc.recycle_id=sc.center_id GROUP BY sc.name ORDER BY total DESC");
          if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='3'>No credit data.</td></tr>";
          while($r=mysqli_fetch_assoc($res)) echo "<tr><td class='td-primary'>{$r['name']}</td><td><span class='badge badge-green'>{$r['total']}</span></td><td class='td-mono'>{$r['actions']}</td></tr>";
        ?></tbody>
      </table></div>
    </div>

    <!-- Report 7 Full Journey -->
    <div class="report-block">
      <div class="report-block-header">
        <div class="report-block-title">Report 7 — Full Device Lifecycle Trace</div>
        <div class="report-block-count">End-to-end chain</div>
      </div>
      <div class="table-wrap"><table>
        <thead><tr><th>Customer</th><th>Device</th><th>Collection Point</th><th>Submitted</th><th>Condition</th><th>Recycling Center</th><th>Outcome</th></tr></thead>
        <tbody><?php
          $res=mysqli_query($conn,"SELECT c.name,CONCAT(d.brand,' ',d.model) AS dev,cp.name AS pt,s.submission_date,s.`condition`,sc.name AS ctr,sa.outcome FROM Customer c JOIN Submission s ON c.consumer_id=s.consumer_id JOIN Device d ON s.device_id=d.device_id JOIN Collection_Point cp ON s.point_id=cp.point_id LEFT JOIN Sorting_Assignment sa ON sa.device_id=d.device_id LEFT JOIN Sorting_Center sc ON sa.center_id=sc.center_id ORDER BY s.submission_date");
          if(mysqli_num_rows($res)==0) echo "<tr class='empty-row'><td colspan='7'>No data available.</td></tr>";
          while($r=mysqli_fetch_assoc($res)){
            $cc=$r['condition']=='Good'?'badge-green':($r['condition']=='Broken'?'badge-red':'badge-amber');
            $oc=$r['outcome']=='Recycled'?'badge-green':($r['outcome']=='Disposed'?'badge-red':($r['outcome']=='Reused'?'badge-blue':'badge-gray'));
            $out=$r['outcome']??'Pending'; $ctr=$r['ctr']??'—';
            echo "<tr><td class='td-primary'>{$r['name']}</td><td>{$r['dev']}</td><td style='color:var(--text-muted)'>{$r['pt']}</td><td class='td-mono'>{$r['submission_date']}</td><td><span class='badge {$cc}'>{$r['condition']}</span></td><td>{$ctr}</td><td><span class='badge {$oc}'>{$out}</span></td></tr>";
          }
        ?></tbody>
      </table></div>
    </div>

  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Reports Module</span></div>
</div>
</body></html>
