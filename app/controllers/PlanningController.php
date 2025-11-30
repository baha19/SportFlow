<?php
// app/controllers/PlanningController.php

class PlanningController {

    private function user() {
        return $_SESSION[SESSION_USER] ?? null;
    }

    private function requireMember() {
        if (!$this->user()) {
            header("Location: " . BASE_URL . "/index.php?url=auth/login");
            exit;
        }
        if ($this->user()['role'] !== 'member') {
            http_response_code(403);
            echo "Access denied";
            exit;
        }
    }

    // Planning de l'adhérent (activités + horaires)
    public function my_planning() {
        $this->requireMember();

        $enrollModel = new Enrollment();
        $planning = $enrollModel->allForMember($this->user()['id']);

        $this->renderFront('planning/my_planning', compact('planning'));
    }

    // Historique de l'adhérent (mêmes données + date inscription)
    public function history() {
        $this->requireMember();

        $enrollModel = new Enrollment();
        $history = $enrollModel->allForMember($this->user()['id']);

        $this->renderFront('planning/history', compact('history'));
    }

    private function renderFront(string $view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/frontoffice/layouts/header.php";
        require __DIR__ . "/../views/frontoffice/$view.php";
        require __DIR__ . "/../views/frontoffice/layouts/footer.php";
    }
}
