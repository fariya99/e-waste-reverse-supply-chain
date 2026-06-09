<?php
require_once '../php/db.php';
$active_page = 'customers';
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM Customer WHERE consumer_id=$eid"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Customers — E-Waste RSCM</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../php/nav.php'; ?>
<div class="main-wrap">
  <div class="topbar">
    <div class="topbar-left"><div class="breadcrumb"><span>E-Waste RSCM</span><span class="breadcrumb-sep">/</span><span>Data Entry</span><span class="breadcrumb-sep">/</span><span class="breadcrumb-current">Customers</span></div></div>
    <div class="topbar-right"><span class="topbar-meta"><?= date('d M Y') ?></span><div class="topbar-avatar">AD</div></div>
  </div>
  <div class="page-content">
    <div class="page-header"><div class="page-header-left"><div class="page-tag">Data Entry</div><h1>Customer Management</h1><p>Register and manage consumers who submit e-waste devices</p></div></div>

    <?php if(isset($_GET['success'])): ?><div class="alert alert-success"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Customer added successfully.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-updated"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Customer updated successfully.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-danger alert-deleted"><svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Customer deleted.</div><?php endif; ?>

    <div class="col-grid">
      <div class="panel">
        <div class="panel-header">
          <div><div class="panel-title"><?= $edit ? 'Edit Customer' : 'New Customer' ?></div><div class="panel-subtitle"><?= $edit ? 'Update existing record' : 'Register a new consumer' ?></div></div>
          <?php if($edit): ?><a href="customer.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?>
        </div>
        <div class="panel-body">
          <?php if($edit): ?>
          <form action="../php/crud.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="table" value="customer">
            <input type="hidden" name="id" value="<?= $edit['consumer_id'] ?>">
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Full Name *</label><input type="text" name="name" value="<?= htmlspecialchars($edit['name']) ?>" required></div>
              <div class="field-group"><label class="field-label">City</label><input type="text" name="city" value="<?= htmlspecialchars($edit['city']) ?>"></div>
              <div class="field-group"><label class="field-label">Contact Number</label><input type="text" name="contact" value="<?= htmlspecialchars($edit['contact']) ?>"></div>
              <button type="submit">Save Changes</button>
            </div>
          </form>
          <?php else: ?>
          <form action="../php/insert_customer.php" method="POST">
            <div class="form-grid">
              <div class="field-group"><label class="field-label">Full Name <span style="color:var(--red)">*</span></label><input type="text" name="name" placeholder="e.g. Ahmed Khan" required></div>
              <div class="field-group"><label class="field-label">City</label><input type="text" name="city" placeholder="e.g. Karachi"></div>
              <div class="field-group"><label class="field-label">Contact Number</label><input type="text" name="contact" placeholder="e.g. 0300-1234567"></div>
              <button type="submit">Add Customer</button>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>
      <div class="panel">
        <div class="panel-header"><div><div class="panel-title">Customer Registry</div><div class="panel-subtitle"><?= mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM Customer"))[0] ?> total records</div></div></div>
        <div class="panel-body-flush table-wrap">
          <table>
            <thead><tr><th>#</th><th>Full Name</th><th>City</th><th>Contact</th><th>Actions</th></tr></thead>
            <tbody>
              <?php
                $result = mysqli_query($conn,"SELECT * FROM Customer ORDER BY consumer_id DESC");
                if(mysqli_num_rows($result)==0) echo "<tr class='empty-row'><td colspan='5'>No customers yet.</td></tr>";
                while($row = mysqli_fetch_assoc($result)):
              ?>
              <tr>
                <td class="td-mono"><?= $row['consumer_id'] ?></td>
                <td class="td-primary"><?= htmlspecialchars($row['name']) ?></td>
                <td style="color:var(--text-secondary)"><?= htmlspecialchars($row['city']) ?></td>
                <td class="td-mono"><?= htmlspecialchars($row['contact']) ?></td>
                <td><div class="action-btns">
                  <a href="customer.php?edit=<?= $row['consumer_id'] ?>" class="btn-edit"><svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</a>
                  <button class="btn-del" onclick="confirmDelete('customer',<?= $row['consumer_id'] ?>,'<?= addslashes(htmlspecialchars($row['name'])) ?>')">Delete</button>
                </div></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="page-footer"><span>E-Waste RSCM &copy; <?= date('Y') ?></span><span class="footer-mono">Customers Module</span></div>
</div>

<?php include '../php/modal.php'; ?>
</body></html>
