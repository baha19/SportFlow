<?php
// app/controllers/EnrollmentController.php

class EnrollmentController {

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

    // member inscrit à une activité
    public function create($activityId) {
        $this->requireRole(['member']);

        $enrollModel = new Enrollment();
        $actModel = new Activity();
        $activity = $actModel->find((int)$activityId);

        if (!$activity) {
            echo "Activity not found";
            return;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $memberId = $this->user()['id'];

            if ($enrollModel->exists($memberId, (int)$activityId)) {
                $errors[] = "Already enrolled.";
            } else {
                $enrollModel->create($memberId, (int)$activityId);
                header("Location: " . BASE_URL . "/index.php?url=enrollment/my_enrollments");
                exit;
            }
        }

        $this->renderFront('enrollments/create', compact('activity','errors'));
    }

    public function my_enrollments() {
        $this->requireRole(['member']);

        $model = new Enrollment();
        $enrollments = $model->allForMember($this->user()['id']);

        $this->renderFront('enrollments/my_enrollments', compact('enrollments'));
    }

    // admin/coach consulte tout
   public function list() {
    $this->requireRole(['admin','coach']);

    $model = new Enrollment();

    // admin voit tout, coach voit uniquement ses activités
    if ($this->user()['role'] === 'coach') {
        $enrollments = $model->allForCoach($this->user()['id']);
    } else {
        $enrollments = $model->allWithDetails();
    }

    $this->renderBack('enrollments/list', compact('enrollments'));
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
}
