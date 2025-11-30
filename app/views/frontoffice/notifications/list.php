<h2>My Notifications</h2>

<?php if (empty($notifications)): ?>
    <div class="alert alert-info">You have no notifications.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Message</th>
            <th>Activity</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($notifications as $n): ?>
        <tr>
            <td><?= htmlspecialchars($n['message']) ?></td>
            <td>
                <?php if (!empty($n['activity_title'])): ?>
                    <?= htmlspecialchars($n['activity_title']) ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= $n['created_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=activity/list">Back to activities</a>