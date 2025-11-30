<?php
$currentUser = $_SESSION[SESSION_USER];
?>

<h2>Activities</h2>

<div class="card" style="margin-bottom:16px;">
    <div style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:220px;">
            <label>Search activities</label>
            <input class="input" id="search-activities-back" placeholder="Search">
        </div>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php?url=activity/create">+ Add Activity</a>
    </div>
</div>

<?php if (empty($activities)): ?>
    <div class="alert alert-info">No activities found.</div>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Coach</th>
            <th>Day</th>
            <th>Time</th>
            <th>Seats</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="activities-body">
    <?php foreach($activities as $a): ?>
        <?php
            $canManage = (
                $currentUser['role'] === 'admin'
                || ($currentUser['role'] === 'coach' && (int)$a['coach_id'] === (int)$currentUser['id'])
            );
        ?>
        <tr>
            <td><?= htmlspecialchars($a['title']) ?></td>
            <td><?= htmlspecialchars($a['coach_name']) ?></td>
            <td><span class="badge"><?= $a['day_of_week'] ?></span></td>
            <td><?= $a['start_time'] ?> → <?= $a['end_time'] ?></td>
            <td><?= $a['enrolled_count'] ?>/<?= $a['capacity'] ?></td>
            <td style="display:flex; gap:8px; flex-wrap:wrap;">
                <?php if ($canManage): ?>
                    <a class="btn btn-ghost"
                       href="<?= BASE_URL ?>/index.php?url=activity/edit/<?= $a['id'] ?>">
                        Edit
                    </a>
                    <a class="btn btn-danger"
                       onclick="return confirm('Delete this activity?')"
                       href="<?= BASE_URL ?>/index.php?url=activity/delete/<?= $a['id'] ?>">
                        Delete
                    </a>
                <?php else: ?>
                    <span style="opacity:0.5; font-size:12px;">Owner only</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<script>
(function() {
    var input = document.getElementById('search-activities-back');
    var tbody = document.getElementById('activities-body');
    var baseUrl = '<?= BASE_URL ?>';

    // Role + id de l'utilisateur courant (pour la recherche AJAX)
    var currentUserRole = '<?= $currentUser['role'] ?>';
    var currentUserId   = <?= (int)$currentUser['id'] ?>;

    if (!input || !tbody) return;

    var timer = null;

    input.addEventListener('input', function() {
        var q = this.value;

        if (timer) clearTimeout(timer);
        timer = setTimeout(function() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', baseUrl + '/index.php?url=activity/search&q=' + encodeURIComponent(q));
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    try {
                        var data = JSON.parse(xhr.responseText);
                        renderRows(data);
                    } catch (e) {
                        console.error(e);
                    }
                }
            };
            xhr.send();
        }, 250);
    });

    function escapeHtml(text) {
        return text
            ? text.replace(/&/g, "&amp;")
                  .replace(/</g, "&lt;")
                  .replace(/>/g, "&gt;")
                  .replace(/"/g, "&quot;")
                  .replace(/'/g, "&#039;")
            : '';
    }

    function renderRows(list) {
        if (!list || list.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6">No activities found.</td></tr>';
            return;
        }

        var html = '';
        for (var i = 0; i < list.length; i++) {
            var a = list[i];

            // même règle que côté PHP
            var canManage =
                currentUserRole === 'admin' ||
                (currentUserRole === 'coach' && parseInt(a.coach_id) === currentUserId);

            html += '<tr>';
            html +=   '<td>' + escapeHtml(a.title) + '</td>';
            html +=   '<td>' + escapeHtml(a.coach_name) + '</td>';
            html +=   '<td><span class="badge">' + a.day_of_week + '</span></td>';
            html +=   '<td>' + a.start_time + ' → ' + a.end_time + '</td>';
            html +=   '<td>' + a.enrolled_count + '/' + a.capacity + '</td>';
            html +=   '<td style="display:flex; gap:8px; flex-wrap:wrap;">';

            if (canManage) {
                html +=     '<a class="btn btn-ghost" href="' + baseUrl
                         + '/index.php?url=activity/edit/' + a.id + '">Edit</a>';
                html +=     '<a class="btn btn-danger" onclick="return confirm(\'Delete this activity?\')" href="'
                         + baseUrl + '/index.php?url=activity/delete/' + a.id + '">Delete</a>';
            } else {
                html +=     '<span style="opacity:0.5; font-size:12px;">Owner only</span>';
            }

            html +=   '</td>';
            html += '</tr>';
        }
        tbody.innerHTML = html;
    }
})();
</script>
