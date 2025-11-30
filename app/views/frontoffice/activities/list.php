<h2>Activities</h2>

<div class="card" style="margin-bottom:16px;">
    <label>Search activities</label>
    <input class="input" id="search-activities-front" placeholder="Search">
</div>

<div id="activities-list" class="list">
<?php foreach($activities as $a): ?>
  <div class="list-item card">
    <div>
      <h3 style="font-size:18px;font-weight:800;margin-bottom:6px;">
        <?= htmlspecialchars($a['title']) ?>
      </h3>
      <div style="opacity:.9;">
        Coach: <b><?= htmlspecialchars($a['coach_name']) ?></b> •
        <?= $a['day_of_week'] ?> <?= $a['start_time'] ?> → <?= $a['end_time'] ?>
      </div>
      <div style="margin-top:6px;">
        <span class="badge">Seats: <?= $a['enrolled_count'] ?>/<?= $a['capacity'] ?></span>
      </div>
    </div>

    <a class="btn btn-primary"
       href="<?= BASE_URL ?>/index.php?url=activity/details/<?= $a['id'] ?>">
       Details
    </a>
  </div>
<?php endforeach; ?>
</div>

<br>
<a class="btn btn-ghost" href="<?= BASE_URL ?>/index.php?url=enrollment/my_enrollments">
  My enrollments
</a>

<script>
(function() {
    var input = document.getElementById('search-activities-front');
    var container = document.getElementById('activities-list');
    var baseUrl = '<?= BASE_URL ?>';

    if (!input || !container) return;

    var timer = null;

    input.addEventListener('input', function() {
        var q = this.value;

        // anti-spam: petit délai
        if (timer) clearTimeout(timer);
        timer = setTimeout(function() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', baseUrl + '/index.php?url=activity/search&q=' + encodeURIComponent(q));
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    try {
                        var data = JSON.parse(xhr.responseText);
                        renderActivities(data);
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

    function renderActivities(list) {
        if (!list || list.length === 0) {
            container.innerHTML = '<div class="alert alert-info">No activities found.</div>';
            return;
        }

        var html = '';
        for (var i = 0; i < list.length; i++) {
            var a = list[i];
            html += '<div class="list-item card">';
            html +=   '<div>';
            html +=     '<h3 style="font-size:18px;font-weight:800;margin-bottom:6px;">'
                     +      escapeHtml(a.title)
                     +  '</h3>';
            html +=     '<div style="opacity:.9;">Coach: <b>'
                     +      escapeHtml(a.coach_name)
                     +  '</b> • '
                     +  a.day_of_week + ' ' + a.start_time + ' → ' + a.end_time + '</div>';
            html +=     '<div style="margin-top:6px;">';
            html +=       '<span class="badge">Seats: '
                     +   a.enrolled_count + '/' + a.capacity + '</span>';
            html +=     '</div>';
            html +=   '</div>';
            html +=   '<a class="btn btn-primary" href="' + baseUrl
                     + '/index.php?url=activity/details/' + a.id + '">Details</a>';
            html += '</div>';
        }
        container.innerHTML = html;
    }
})();
</script>
