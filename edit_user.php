<?php
include 'db.php';
$pageTitle = 'Edit User — EventHub';

// validate id
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: users.php');
    exit;
}

// fetch existing user
try {
    $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    error_log('DB error fetching user: ' . $e->getMessage());
    $user = false;
}

if (!$user) {
    header('Location: users.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Both name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $upd = $pdo->prepare('UPDATE users SET name=?, email=? WHERE id=?');
            $upd->execute([$name, $email, $id]);
            header('Location: users.php?updated=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'A user with that email already exists.';
            } else {
                error_log('DB error updating user: ' . $e->getMessage());
                $error = 'Update failed. Please try again.';
            }
        }
    }

    // repopulate form values
    $user['name']  = $name;
    $user['email'] = $email;
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:540px;">
  <a href="users.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back</a>
  <h1 class="page-title">Edit <em>User</em></h1>

  <?php if ($error): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="edit_user.php?id=<?= $id ?>">

        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="update" class="btn btn-accent">Save Changes</button>
          <a href="users.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>