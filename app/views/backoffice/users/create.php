<h2>Add User</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">

    <label>Name</label>
    <input class="input" name="name" placeholder="Full name">

    <label>Email</label>
    <input class="input" name="email" placeholder="Email">

    <label>Password</label>
    <input class="input" name="password" placeholder="Password">

    <label>Role</label>
    <select class="input" name="role">
        <option value="member">Adhérent</option>
        <option value="coach">Entraîneur</option>
        <option value="admin">Admin</option>
    </select>

    <div style="display:flex; gap:8px; margin-top:8px;">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=user/list">Cancel</a>
    </div>
</form>
