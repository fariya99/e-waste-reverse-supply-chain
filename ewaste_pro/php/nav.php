<?php
// Shared sidebar navigation
// Usage: include '../php/nav.php';
// Set $active_page before including, e.g. $active_page = 'dashboard';

$nav_items = [
  'dashboard'         => ['label' => 'Dashboard',         'href' => 'index.php',            'group' => 'Overview'],
  'customers'         => ['label' => 'Customers',          'href' => 'customer.php',         'group' => 'Data Entry'],
  'devices'           => ['label' => 'Devices',            'href' => 'device.php',           'group' => 'Data Entry'],
  'submissions'       => ['label' => 'Submissions',        'href' => 'submission.php',       'group' => 'Data Entry'],
  'collection_points' => ['label' => 'Collection Points',  'href' => 'collection_points.php','group' => 'Logistics'],
  'batch_transfer'    => ['label' => 'Batch Transfer',     'href' => 'batch_transfer.php',   'group' => 'Logistics'],
  'sorting_centers'   => ['label' => 'Sorting Centers',    'href' => 'sorting_center.php',   'group' => 'Processing'],
  'assignments'       => ['label' => 'Assignments',        'href' => 'assignment.php',       'group' => 'Processing'],
  'hazardous'         => ['label' => 'Hazardous Disposal', 'href' => 'hazardous.php',        'group' => 'Processing'],
  'recovery'          => ['label' => 'Material Recovery',  'href' => 'recovery.php',         'group' => 'Analytics'],
  'carbon'            => ['label' => 'Carbon Credits',     'href' => 'carbon.php',           'group' => 'Analytics'],
  'reports'           => ['label' => 'Reports',            'href' => 'reports.php',          'group' => 'Analytics'],
];

$icons = [
  'dashboard'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
  'customers'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'devices'           => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
  'submissions'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
  'collection_points' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
  'batch_transfer'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
  'sorting_centers'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
  'assignments'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
  'hazardous'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
  'recovery'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>',
  'carbon'            => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
  'reports'           => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
];

$prev_group = '';
?>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
      </div>
      <div class="logo-text">
        <div class="logo-title">E-Waste RSCM</div>
        <div class="logo-sub">Management System</div>
      </div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php foreach($nav_items as $key => $item):
      if($item['group'] !== $prev_group):
        $prev_group = $item['group'];
    ?>
      <div class="nav-section-label"><?= $item['group'] ?></div>
    <?php endif; ?>
    <a href="<?= $item['href'] ?>" class="nav-item <?= (isset($active_page) && $active_page === $key) ? 'active' : '' ?>">
      <?= $icons[$key] ?>
      <?= $item['label'] ?>
    </a>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="system-badge">
      <div class="system-badge-label">System Status</div>
      <div class="system-badge-status">
        <span class="status-dot"></span>
        All Systems Operational
      </div>
    </div>
  </div>
</aside>
