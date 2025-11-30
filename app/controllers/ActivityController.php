<?php

class ActivityController {

    private function user() {
        return $_SESSION[SESSION_USER] ?? null;
    }

    private function requireLogin() {
        if (!$this->user()) {
            header("Location: " . BASE_URL . "/index.php?url=auth/login");
            exit;
        }
    }

    private function requireRole(array $roles) {
        $this->requireLogin();
        if (!in_array($this->user()['role'], $roles)) {
            http_response_code(403);
            echo "Access denied";
            exit;
        }
    }

    public function list() {
        $this->requireLogin();

        $model = new Activity();
        $activities = $model->allWithCoach();

        if (in_array($this->user()['role'], ['admin','coach'])) {
            $this->renderBack('activities/list', compact('activities'));
        } else {
            $this->renderFront('activities/list', compact('activities'));
        }
    }

    public function details($id) {
        $this->requireLogin();

        $model = new Activity();
        $activity = $model->find((int)$id);

        if (!$activity) {
            echo "Activity not found";
            return;
        }

        $this->renderFront('activities/details', compact('activity'));
    }

   public function create() {
        $this->requireRole(['admin','coach']);

        $model   = new Activity();
        $coaches = $model->coaches();
        $errors  = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $this->user();

    $data = [
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'day_of_week' => $_POST['day_of_week'] ?? '',
        'start_time'  => $_POST['start_time'] ?? '',
        'end_time'    => $_POST['end_time'] ?? '',
        'capacity'    => (int)($_POST['capacity'] ?? 0),
    ];

    if ($user['role'] === 'coach') {
        $data['coach_id'] = (int)$user['id'];
    } else {
        // admin choisit le coach
        $data['coach_id'] = (int)($_POST['coach_id'] ?? 0);
    }

    $errors = [];

    // contrôles de saisie
    if (strlen($data['title']) < 3) {
        $errors[] = "Title too short";
    }
    if ($data['capacity'] <= 0) {
        $errors[] = "Capacity must be > 0";
    }
    if ($user['role'] === 'admin' && !$data['coach_id']) {
        $errors[] = "Choose coach";
    }

    if (empty($errors)) {

        $model->create($data);

        // notifications (comme déjà fait)
        $pdo        = Database::getInstance();
        $activityId = (int)$pdo->lastInsertId();

        if (class_exists('Notification')) {
            $notifModel = new Notification();
            $notifModel->createForAllMembersOnActivity(
                $activityId,
                "Nouvelle activité : " . $data['title']
            );
        }

        header("Location: " . BASE_URL . "/index.php?url=activity/list");
        exit;
    }
}


        $this->renderBack('activities/create', compact('errors','coaches'));
    }

   public function edit($id) {
    $this->requireRole(['admin','coach']);

    $user  = $this->user();
    $model = new Activity();
    $activity = $model->find((int)$id);
    $coaches  = $model->coaches();
    $errors = [];

    if (!$activity) {
        echo "Activity not found";
        return;
    }

    // 🔒 Coach ne peut éditer que SES activités
    if ($user['role'] === 'coach' && (int)$activity['coach_id'] !== (int)$user['id']) {
        // soit tu utilises ta vue 403 :
        if (method_exists($this, 'renderAccessDenied')) {
            $this->renderAccessDenied();
        } else {
            http_response_code(403);
            echo "Access denied";
        }
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'title'       => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'day_of_week' => $_POST['day_of_week'] ?? '',
            'start_time'  => $_POST['start_time'] ?? '',
            'end_time'    => $_POST['end_time'] ?? '',
            'capacity'    => (int)($_POST['capacity'] ?? 0),
        ];

        // admin peut changer le coach, coach NON
        if ($user['role'] === 'admin') {
            $data['coach_id'] = (int)($_POST['coach_id'] ?? 0);
        } else {
            $data['coach_id'] = (int)$activity['coach_id']; // reste lui
        }

        if (strlen($data['title']) < 3) $errors[] = "Title too short";
        if ($data['capacity'] <= 0)    $errors[] = "Capacity must be > 0";

        if (empty($errors)) {
            $model->update((int)$id, $data);
            header("Location: " . BASE_URL . "/index.php?url=activity/list");
            exit;
        }
    }

    $this->renderBack('activities/edit', compact('errors','activity','coaches'));
}


public function delete($id) {
    $this->requireRole(['admin','coach']);

    $user  = $this->user();
    $model = new Activity();
    $activity = $model->find((int)$id);

    if (!$activity) {
        echo "Activity not found";
        return;
    }

    // 🔒 Coach ne peut supprimer que SES activités
    if ($user['role'] === 'coach' && (int)$activity['coach_id'] !== (int)$user['id']) {
        if (method_exists($this, 'renderAccessDenied')) {
            $this->renderAccessDenied();
        } else {
            http_response_code(403);
            echo "Access denied";
        }
        return;
    }

    $model->delete((int)$id);
    header("Location: " . BASE_URL . "/index.php?url=activity/list");
    exit;
}

    private function renderFront(string $view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/frontoffice/layouts/header.php";
        require __DIR__ . "/../views/frontoffice/$view.php";
        require __DIR__ . "/../views/frontoffice/layouts/footer.php";
    }

    private function renderBack(string $view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/backoffice/layouts/header.php";
        require __DIR__ . "/../views/backoffice/$view.php";
        require __DIR__ . "/../views/backoffice/layouts/footer.php";
    }
public function search()
{
    $term = isset($_GET['q']) ? trim($_GET['q']) : '';

    $model = new Activity();

    if ($term === '') {
        $activities = $model->allWithCoach();
    } else {
        $activities = $model->search($term);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($activities);
    exit;
}


protected function renderAccessDenied()
{
    require __DIR__ . '/../views/errors/403.php';
}


}
