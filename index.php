<?php
include 'db.php';
$pageTitle = 'Registrations — EventHub';

$sql = "SELECT registrations.id,
               users.name        AS user_name,
               users.email,
               events.event_name,
               events.event_date,
               registrations.phone,
               registrations.created_at
        FROM   registrations
        INNER JOIN users  ON registrations.user_id  = users.id
        INNER JOIN events ON registrations.event_id = events.id
        ORDER BY registrations.created_at DESC";

try {
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('DB error fetching registrations: ' . $e->getMessage());
    $rows = [];
}
?>
<?php include '_header.php'; ?>

<div class="page">

  <h1 class="page-title">All <em>Registrations</em></h1>
  <p class="page-subtitle">Manage event sign-ups, edit details, or remove entries below.</p>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✓ Registration deleted successfully.</div>
  <?php endif; ?>

  <div class="card">
    <?php if (!empty($rows)): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Email</th>
            <th>Event</th>
            <th>Event Date</th>
            <th>Phone</th>
            <th>Registered</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach ($rows as $row): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= htmlspecialchars($row['user_name']) ?></strong></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($row['event_name']) ?></span></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($row['event_date']))) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($row['created_at']))) ?></td>
            <td>
              <div class="actions">
                <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
                <form method="POST" action="delete.php" onsubmit="return confirm('Delete this registration? This cannot be undone.');" style="display:inline;">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button type="submit" class="btn btn-danger">✕ Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
      <p>No registrations yet. <a href="create.php" style="color:var(--accent);">Register the first participant →</a></p>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php include '_footer.php'; ?>
