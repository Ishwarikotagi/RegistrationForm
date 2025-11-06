<?php
require 'db.php';

function safe($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT id, first_name, last_name, email, phone, created_at, resume_path 
        FROM registrations ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error fetching data: " . $conn->error);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Registrations</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>All Registrations</h1>
  <a class="button" href="index.html">+ Add New</a>

  <?php if ($result->num_rows === 0): ?>
    <p>No registrations found.</p>
  <?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Date</th><th>Resume</th><th>Actions</th>
      </tr>
      <?php while($r = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo safe($r['id']); ?></td>
        <td><?php echo safe($r['first_name'].' '.$r['last_name']); ?></td>
        <td><?php echo safe($r['email']); ?></td>
        <td><?php echo safe($r['phone']); ?></td>
        <td><?php echo safe($r['created_at']); ?></td>
        <td>
          <?php if(!empty($r['resume_path'])): ?>
            <a href="<?php echo safe($r['resume_path']); ?>" target="_blank">View</a>
          <?php else: ?>
            N/A
          <?php endif; ?>
        </td>
        <td>
          <a class="button" href="update.php?id=<?php echo safe($r['id']); ?>">Edit</a>
          <a class="button" style="background:red" href="delete.php?id=<?php echo safe($r['id']); ?>" onclick="return confirm('Delete this record?');">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</div>
</body>
</html>

<?php $conn->close(); ?>
