<?php
include 'db.php';
$pageTitle = 'Edit Registration — EventHub';

// Validate ID from GET
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch existing registration with joined data
try {
    $stmt = $pdo->prepare(
        "SELECT registrations.id,
                registrations.user_id,
                registrations.event_id,
                registrations.phone,
                users.name  AS user_name,
                events.event_name,
                events.event_date
         FROM   registrations
         INNER JOIN users  ON registrations.user_id  = users.id
         INNER JOIN events ON registrations.event_id = events.id
         WHERE  registrations.id = ?"
    );
    $stmt->execute([$id]);
    $reg = $stmt->fetch();
} catch (PDOException $e) {
    error_log('DB error fetching registration: ' . $e->getMessage());
    $reg = false;
}

if (!$reg) {
    header("Location: index.php");
    exit;
}

// Fetch dropdowns
try {
    $users  = $pdo->query("SELECT id, name, email FROM users ORDER BY name")->fetchAll();
    $events = $pdo->query("SELECT id, event_name, event_date FROM events ORDER BY event_date DESC")->fetchAll();
} catch (PDOException $e) {
    error_log('DB error fetching users/events: ' . $e->getMessage());
    $users = [];
    $events = [];
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $new_user_id  = intval($_POST['user_id']  ?? 0);
    $new_event_id = intval($_POST['event_id'] ?? 0);
    $new_phone    = trim($_POST['phone'] ?? '');

    if ($new_user_id <= 0 || $new_event_id <= 0 || $new_phone === '') {
        $error = 'All fields are required.';
    } else {
        try {
            $upd = $pdo->prepare(
                "UPDATE registrations SET user_id=?, event_id=?, phone=? WHERE id=?"
            );
            $upd->execute([$new_user_id, $new_event_id, $new_phone, $id]);
            header("Location: index.php?updated=1");
            exit;
        } catch (PDOException $e) {
            error_log('DB error updating registration: ' . $e->getMessage());
            $error = 'Update failed. Please try again.';
        }
    }

    // Re-fetch updated reg values for form repopulation
    $reg['user_id']  = $new_user_id;
    $reg['event_id'] = $new_event_id;
    $reg['phone']    = $new_phone;
    // no need to reset arrays; they are plain PHP arrays already
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:560px;">

  <a href="index.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back to List</a>
  <h1 class="page-title">Edit <em>Registration</em></h1>
  <p class="page-subtitle">Update the participant, event, or contact details.</p>

  <?php if ($error): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="edit.php?id=<?= $id ?>">

        <div class="form-group">
          <label for="user_id">Participant</label>
          <select id="user_id" name="user_id" required>
            <option value="">— Select a user —</option>
            <?php foreach ($users as $u): ?>
              <option value="<?= (int)$u['id'] ?>"
                <?= ((int)$reg['user_id'] === (int)$u['id']) ? 'selected' : '' ?>>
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
                <?= ((int)$reg['event_id'] === (int)$e['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($e['event_name']) ?> — <?= date('M j, Y', strtotime($e['event_date'])) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone"
                 placeholder="e.g. +1 555 000 1234"
                 value="<?= htmlspecialchars($reg['phone']) ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="update" class="btn btn-accent">Save Changes</button>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>
