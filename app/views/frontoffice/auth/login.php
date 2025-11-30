<h2>Login</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">
    <label>Email</label>
    <input class="input" type="email" name="email" placeholder="email@example.com">

    <label>Password</label>
    <input class="input" type="password" name="password" placeholder="Password">

    <button class="btn btn-primary" type="submit">Login</button>
</form>
