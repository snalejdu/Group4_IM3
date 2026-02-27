<?php
include 'db.php';
$pageTitle = 'Edit Event — EventHub';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: events.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, event_name, event_date FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $event = $stmt->fetch();
} catch (PDOException $e) {
    error_log('DB error fetching event: ' . $e->getMessage());
    $event = false;
}

if (!$event) {
    header('Location: events.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = trim($_POST['event_name'] ?? '');
    $date = trim($_POST['event_date'] ?? '');

    if ($name === '' || $date === '') {
        $error = 'Both event name and date are required.';
    } elseif (!strtotime($date)) {
        $error = 'Please enter a valid date.';
    } else {
        try {
            $upd = $pdo->prepare('UPDATE events SET event_name=?, event_date=? WHERE id=?');
            $upd->execute([$name, $date, $id]);
            header('Location: events.php?updated=1');
            exit;
        } catch (PDOException $e) {
            error_log('DB error updating event: ' . $e->getMessage());
            $error = 'Update failed. Please try again.';
        }
    }

    $event['event_name'] = $name;
    $event['event_date'] = $date;
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:540px;">
  <a href="events.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back</a>
  <h1 class="page-title">Edit <em>Event</em></h1>

  <?php if ($error): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="edit_event.php?id=<?= $id ?>">

        <div class="form-group">
          <label for="event_name">Event Name</label>
          <input type="text" id="event_name" name="event_name" value="<?= htmlspecialchars($event['event_name']) ?>" required>
        </div>

        <div class="form-group">
          <label for="event_date">Event Date</label>
          <input type="date" id="event_date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="update" class="btn btn-accent">Save Changes</button>
          <a href="events.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>