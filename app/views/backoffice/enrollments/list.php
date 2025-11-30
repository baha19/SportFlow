<h2>Enrollments</h2>

<?php if (empty($enrollments)): ?>
    <div class="alert alert-info">No enrollments found.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Member</th>
            <th>Email</th>
            <th>Activity</th>
            <th>Coach</th>
            <th>Schedule</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach($enrollments as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['member_name']) ?></td>
            <td><?= htmlspecialchars($e['member_email']) ?></td>
            <td><?= htmlspecialchars($e['activity_title']) ?></td>
            <td><?= htmlspecialchars($e['coach_name']) ?></td>
            <td><?= $e['day_of_week'] ?> <?= $e['start_time'] ?>–<?= $e['end_time'] ?></td>
            <td><?= $e['enrolled_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
