<h2>Edit User</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">
    <label>Name</label>
    <input class="input" type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Email</label>
    <input class="input" type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

    <label>Role</label>
    <select class="input" name="role" required>
        <option value="member" <?= $user['role']=='member'?'selected':'' ?>>Adhérent</option>
        <option value="coach" <?= $user['role']=='coach'?'selected':'' ?>>Entraîneur</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>

    <div style="display:flex; gap:8px; margin-top:8px;">
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=user/list">Cancel</a>
    </div>
</form>
