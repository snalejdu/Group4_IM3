<?php
include 'db.php';
$pageTitle = 'Add Event — EventHub';
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $event_name = trim($_POST['event_name'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');

    if ($event_name === '' || $event_date === '') {
        $error = 'Both event name and date are required.';
    } elseif (!strtotime($event_date)) {
        $error = 'Please enter a valid date.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO events (event_name, event_date) VALUES (?, ?)");
            $stmt->execute([$event_name, $event_date]);
            $success = "Event '" . htmlspecialchars($event_name) . "' created successfully!";
        } catch (PDOException $e) {
            error_log('DB error inserting event: ' . $e->getMessage());
            $error = 'An unexpected error occurred. Please try again.';
        }
    }
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:540px;">

  <a href="index.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back</a>
  <h1 class="page-title">Add an <em>Event</em></h1>
  <p class="page-subtitle">Create a new event that participants can register for.</p>

  <?php if ($error):   ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="add_event.php">

        <div class="form-group">
          <label for="event_name">Event Name</label>
          <input type="text" id="event_name" name="event_name"
                 placeholder="e.g. Annual Tech Summit"
                 value="<?= htmlspecialchars($_POST['event_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="event_date">Event Date</label>
          <input type="date" id="event_date" name="event_date"
                 value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="submit" class="btn btn-accent">Create Event</button>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>