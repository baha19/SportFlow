<h2>Add Activity</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach($errors as $e) echo "• $e<br>"; ?>
  </div>
<?php endif; ?>

<form method="POST" class="card">
    <label>Title</label>
    <input class="input" name="title" placeholder="Activity title">

    <label>Description</label>
    <textarea class="input" name="description" placeholder="Activity description"></textarea>

<label>Day of week</label>
<div class="select-wrapper">
    <select class="select-modern" name="day_of_week">
        <option value="">Choose day</option>
        <option>Mon</option>
        <option>Tue</option>
        <option>Wed</option>
        <option>Thu</option>
        <option>Fri</option>
        <option>Sat</option>
        <option>Sun</option>
    </select>
    <span class="select-icon">📅</span>
</div>

 <label>Day of week</label>
<div class="select-wrapper">
    <select class="select-modern" name="day_of_week">
        <option value="">Choose day</option>
        <option>Mon</option>
        <option>Tue</option>
        <option>Wed</option>
        <option>Thu</option>
        <option>Fri</option>
        <option>Sat</option>
        <option>Sun</option>
    </select>
    <span class="select-icon">📅</span>
</div>

<div style="display:flex; gap:10px; margin-top:10px;">
    <div style="flex:1;">
        <label>Start time</label>
        <div class="select-wrapper">
            <select class="select-modern" name="start_time">
                <option value="">Choose start time</option>
                <option>08:00</option>
                <option>09:00</option>
                <option>10:00</option>
                <option>11:00</option>
                <option>14:00</option>
                <option>15:00</option>
                <option>16:00</option>
            </select>
        </div>
    </div>

    <div style="flex:1;">
        <label>End time</label>
        <div class="select-wrapper">
            <select class="select-modern" name="end_time">
                <option value="">Choose end time</option>
                <option>09:00</option>
                <option>10:00</option>
                <option>11:00</option>
                <option>12:00</option>
                <option>15:00</option>
                <option>16:00</option>
                <option>17:00</option>
            </select>
        </div>
    </div>
</div>


    <label>Capacity</label>
    <input class="input" name="capacity" placeholder="Capacity">

    <?php if ($_SESSION[SESSION_USER]['role'] === 'admin'): ?>
        <label>Coach</label>
        <select class="input" name="coach_id">
            <option value="">Choose coach</option>
            <?php foreach($coaches as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <div class="alert alert-info" style="margin-top:8px;">
            Coach: <b><?= htmlspecialchars($_SESSION[SESSION_USER]['name']) ?></b><br>
            
        </div>
    <?php endif; ?>

    <div style="display:flex; gap:8px; margin-top:8px;">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=activity/list">Cancel</a>
    </div>
</form>
