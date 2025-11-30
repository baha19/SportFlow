<div class="card">
  <h2><?= htmlspecialchars($activity['title']) ?></h2>

  <p style="margin-top:10px;">
    <?= nl2br(htmlspecialchars($activity['description'])) ?>
  </p>

  <p style="margin-top:12px; opacity:.9;">
    Day: <b><?= $activity['day_of_week'] ?></b><br>
    Time: <?= $activity['start_time'] ?> → <?= $activity['end_time'] ?><br>
    Coach: <b><?= htmlspecialchars($activity['coach_name']) ?></b><br>
    Capacity: <?= $activity['capacity'] ?>
  </p>

  <div style="margin-top:16px; display:flex; gap:10px;">
    <?php if (($_SESSION[SESSION_USER]['role'] ?? '') === 'member'): ?>
      <a class="btn btn-primary"
         href="<?= BASE_URL ?>/index.php?url=enrollment/create/<?= $activity['id'] ?>">
        Enroll
      </a>
    <?php endif; ?>

    <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=activity/list">Back</a>
  </div>
</div>
