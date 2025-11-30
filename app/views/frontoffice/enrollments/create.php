<h2>Enroll to: <?= htmlspecialchars($activity['title']) ?></h2>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach($errors as $e): ?>
            <li style="color:red;"><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <p>Confirm enrollment?</p>
    <button type="submit">Yes, Enroll</button>
</form>

<a href="<?= BASE_URL ?>/index.php?url=activity/details/<?= $activity['id'] ?>">Cancel</a>
