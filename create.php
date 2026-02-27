<?php
include 'db.php';
$pageTitle = 'Register Participant — EventHub';
$error   = '';
$success = '';

// Fetch users and events for dropdowns
try {
    $users  = $pdo->query("SELECT id, name, email FROM users ORDER BY name")->fetchAll();
    $events = $pdo->query("SELECT id, event_name, event_date FROM events ORDER BY event_date DESC")->fetchAll();
} catch (PDOException $e) {
    error_log('DB error fetching dropdown data: ' . $e->getMessage());
    $users  = [];
    $events = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $user_id  = intval($_POST['user_id']  ?? 0);
    $event_id = intval($_POST['event_id'] ?? 0);
    $phone    = trim($_POST['phone'] ?? '');

    if ($user_id <= 0 || $event_id <= 0 || $phone === '') {
        $error = 'All fields are required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id, phone) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $event_id, $phone]);
            header("Location: index.php?registered=1");
            exit;
        } catch (PDOException $e) {
            error_log('DB error inserting registration: ' . $e->getMessage());
            $error = 'Registration failed. Please try again.';
        }
    }

    // repopulate dropdowns by re-running queries
    try {
        $users  = $pdo->query("SELECT id, name, email FROM users ORDER BY name")->fetchAll();
        $events = $pdo->query("SELECT id, event_name, event_date FROM events ORDER BY event_date DESC")->fetchAll();
    } catch (PDOException $e) {
        // nothing; keep previous arrays
    }
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:560px;">

  <a href="index.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back</a>
  <h1 class="page-title">Register a <em>Participant</em></h1>
  <p class="page-subtitle">Assign a user to an event and capture their contact info.</p>

  <?php if ($error): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="create.php">

        <div class="form-group">
          <label for="user_id">Participant</label>
          <select id="user_id" name="user_id" required>
            <option value="">— Select a user —</option>
            <?php foreach ($users as $u): ?>
              <option value="<?= (int)$u['id'] ?>"
                <?= ((int)($_POST['user_id'] ?? 0) === (int)$u['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="event_id">Event</label>
          <select id="event_id" name="event_id" required>
            <option value="">— Select an event —</option>
            <?php foreach ($events as $e): ?>
              <option value="<?= (int)$e['id'] ?>"
                <?= ((int)($_POST['event_id'] ?? 0) === (int)$e['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($e['event_name']) ?> — <?= date('M j, Y', strtotime($e['event_date'])) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone"
                 placeholder="e.g. +1 555 000 1234"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="submit" class="btn btn-accent">Register →</button>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>
