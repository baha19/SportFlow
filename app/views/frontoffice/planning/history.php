<h2>My History</h2>

<?php if (empty($history)): ?>
    <div class="alert alert-info">No history yet.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Activity</th>
            <th>Coach</th>
            <th>Day</th>
            <th>Time</th>
            <th>Enrolled at</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($history as $h): ?>
        <tr>
            <td><?= htmlspecialchars($h['title']) ?></td>
            <td><?= htmlspecialchars($h['coach_name']) ?></td>
            <td><?= $h['day_of_week'] ?></td>
            <td><?= $h['start_time'] ?> → <?= $h['end_time'] ?></td>
            <td><?= $h['enrolled_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=planning/my_planning">
  Back to planning
</a>
