<h2>Create Account</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">
    <label>Name</label>
    <input class="input" type="text" name="name" placeholder="Full name" required>

    <label>Email</label>
    <input class="input" type="email" name="email" placeholder="email@example.com" required>

    <label>Password</label>
    <input class="input" type="password" name="password" placeholder="Password" required>

    <label>Role</label>
    <select class="input" name="role">
        <option value="member">Adhérent</option>
        <option value="coach">Entraîneur</option>
        <option value="admin">Admin</option>
    </select>

    <button class="btn btn-primary" type="submit">Register</button>
</form>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=auth/login">Back to login</a>
