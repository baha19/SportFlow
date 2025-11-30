<?php

class NotificationController
{
    // Simple helper local (si tu n'as pas de BaseController)
    private function requireMember()
    {
        if (!isset($_SESSION[SESSION_USER]) || $_SESSION[SESSION_USER]['role'] !== 'member') {
            header("Location: " . BASE_URL . "/index.php?url=auth/login");
            exit;
        }
    }

    public function list()
    {
        $this->requireMember();

        $user = $_SESSION[SESSION_USER];
        $notifModel = new Notification();
        $notifications = $notifModel->getByUser($user['id']);

        // Marquer tout comme lu
        $notifModel->markAllReadByUser($user['id']);

        // Vue front
        // Si tu as une méthode renderFront() dans un contrôleur parent,
        // adapte en conséquence. Sinon, tu peux faire un require simple :
        require __DIR__ . '/../views/frontoffice/layouts/header.php';
        require __DIR__ . '/../views/frontoffice/notifications/list.php';
        require __DIR__ . '/../views/frontoffice/layouts/footer.php';
    }
}
