<h2>My Enrollments</h2>

<?php if (empty($enrollments)): ?>
    <div class="alert alert-info">You have no enrollments yet.</div>
<?php else: ?>
  <div class="list">
    <?php foreach($enrollments as $e): ?>
      <div class="list-item card">
        <div>
          <h3 style="font-size:17px;font-weight:800;margin-bottom:4px;">
            <?= htmlspecialchars($e['title']) ?>
          </h3>
          <div style="opacity:.9;">
            Coach: <b><?= htmlspecialchars($e['coach_name']) ?></b><br>
            <?= $e['day_of_week'] ?> <?= $e['start_time'] ?> → <?= $e['end_time'] ?>
          </div>
        </div>
        <div style="font-size:12px; opacity:.75;">
          Enrolled at:<br><?= $e['enrolled_at'] ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=activity/list">Back to activities</a>
