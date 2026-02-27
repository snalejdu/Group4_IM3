<?php
include 'db.php';
$pageTitle = 'Add User — EventHub';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Both name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$name, $email]);
            $success = "User '" . htmlspecialchars($name) . "' added successfully!";
        } catch (PDOException $e) {
            // 23000 is the SQLSTATE code for integrity constraint violation (e.g. duplicate)
            if ($e->getCode() === '23000') {
                $error = 'A user with that email already exists.';
            } else {
                error_log('DB error inserting user: ' . $e->getMessage());
                $error = 'An unexpected error occurred. Please try again.';
            }
        }
    }
}
?>
<?php include '_header.php'; ?>

<div class="page" style="max-width:540px;">

  <a href="index.php" class="btn btn-ghost btn-sm" style="margin-bottom:1.5rem;">← Back</a>
  <h1 class="page-title">Add a <em>User</em></h1>
  <p class="page-subtitle">Create a new participant account.</p>

  <?php if ($error):   ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <div class="card">
    <div class="form-body">
      <form method="POST" action="add_user.php" novalidate>

        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name"
                 placeholder="e.g. Jane Appleseed"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email"
                 placeholder="e.g. jane@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div style="display:flex; gap:1rem; align-items:center; margin-top:.5rem;">
          <button type="submit" name="submit" class="btn btn-accent">Add User</button>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '_footer.php'; ?>