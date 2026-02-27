<?php
include 'db.php';
$pageTitle = 'Events — EventHub';

try {
    $stmt = $pdo->query("SELECT id, event_name, event_date, created_at FROM events ORDER BY event_date DESC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('DB error fetching events: ' . $e->getMessage());
    $events = [];
}
?>
<?php include '_header.php'; ?>

<div class="page">
  <h1 class="page-title">All <em>Events</em></h1>
  <p class="page-subtitle">See scheduled events. <a href="add_event.php" class="btn btn-accent" style="margin-left:1rem;">+ Add Event</a></p>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✓ Event updated successfully.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✓ Event deleted successfully.</div>
  <?php endif; ?>

  <div class="card">
    <?php if (!empty($events)): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Date</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach ($events as $e): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($e['event_name']) ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($e['event_date']))) ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($e['created_at']))) ?></td>
            <td>
              <a href="edit_event.php?id=<?= (int)$e['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
              <form method="POST" action="delete_event.php" onsubmit="return confirm('Delete this event? Registrations will be removed too.');" style="display:inline;">
                <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                <button type="submit" class="btn btn-danger">✕ Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
      <p>No events yet. <a href="add_event.php" style="color:var(--accent);">Create the first event →</a></p>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php include '_footer.php'; ?>