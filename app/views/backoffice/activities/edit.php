<h2>Edit Activity</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">
    <label>Title</label>
    <input class="input" name="title" value="<?= htmlspecialchars($activity['title']) ?>" required>

    <label>Description</label>
    <textarea class="input" name="description" required><?= htmlspecialchars($activity['description']) ?></textarea>

    <label>Day of week</label>
    <select class="input" name="day_of_week" required>
        <?php foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <option value="<?= $d ?>" <?= $activity['day_of_week']===$d?'selected':'' ?>>
                <?= $d ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div style="display:flex; gap:10px;">
        <div style="flex:1;">
            <label>Start time</label>
            <input class="input" type="time" name="start_time"
                   value="<?= $activity['start_time'] ?>" required>
        </div>
        <div style="flex:1;">
            <label>End time</label>
            <input class="input" type="time" name="end_time"
                   value="<?= $activity['end_time'] ?>" required>
        </div>
    </div>

    <label>Capacity</label>
    <input class="input" type="number" name="capacity"
           value="<?= $activity['capacity'] ?>" required>

    <label>Coach</label>
    <select class="input" name="coach_id" required>
        <?php foreach($coaches as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $activity['coach_id']==$c['id']?'selected':'' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div style="display:flex; gap:8px; margin-top:8px;">
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=activity/list">Cancel</a>
    </div>
</form>
