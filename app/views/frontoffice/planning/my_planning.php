<h2>My Planning</h2>

<?php if (empty($planning)): ?>
    <div class="alert alert-info">You are not enrolled in any activity yet.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Activity</th>
            <th>Coach</th>
            <th>Day</th>
            <th>Time</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($planning as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><?= htmlspecialchars($p['coach_name']) ?></td>
            <td><?= $p['day_of_week'] ?></td>
            <td><?= $p['start_time'] ?> → <?= $p['end_time'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=planning/history">See my history</a>
