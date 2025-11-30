<h2>Users</h2>

<a class="btn btn-primary" href="<?= BASE_URL ?>/index.php?url=user/create">+ Add User</a>

<br><br>

<?php if (empty($users)): ?>
    <div class="alert alert-info">No users found.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <span class="badge"><?= $u['role'] ?></span>
            </td>
            <td style="display:flex; gap:8px; flex-wrap:wrap;">
                <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=user/edit/<?= $u['id'] ?>">
                    Edit
                </a>

                <?php if ($u['id'] != $_SESSION[SESSION_USER]['id']): ?>
                    <a class="btn btn-danger"
                       onclick="return confirm('Delete this user?')"
                       href="<?= BASE_URL ?>/index.php?url=user/delete/<?= $u['id'] ?>">
                        Delete
                    </a>
                <?php else: ?>
                    <span style="opacity:.7;font-weight:700;">current</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
