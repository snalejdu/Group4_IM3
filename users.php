<?php
include 'db.php';
$pageTitle = 'Users — EventHub';

try {
    $stmt = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY name");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('DB error fetching users: ' . $e->getMessage());
    $users = [];
}
?>
<?php include '_header.php'; ?>

<div class="page">
  <h1 class="page-title">All <em>Users</em></h1>
  <p class="page-subtitle">View active participant accounts. <a href="add_user.php" class="btn btn-accent" style="margin-left:1rem;">+ Add User</a></p>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✓ User updated successfully.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✓ User deleted successfully.</div>
  <?php endif; ?>

  <div class="card">
    <?php if (!empty($users)): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach ($users as $u): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($u['created_at']))) ?></td>
            <td>
              <a href="edit_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
              <form method="POST" action="delete_user.php" onsubmit="return confirm('Delete this user? Registrations will be removed too.');" style="display:inline;">
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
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
      <p>No users yet. <a href="add_user.php" style="color:var(--accent);">Create the first user →</a></p>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php include '_footer.php'; ?>