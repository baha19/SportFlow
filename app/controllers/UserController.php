<?php
// app/controllers/UserController.php

class UserController {

    private function user() {
        return $_SESSION[SESSION_USER] ?? null;
    }
protected function renderAccessDenied()
{
    require __DIR__ . '/../views/errors/403.php';
}

    private function requireAdmin() {
        if (!$this->user()) {
            header("Location: " . BASE_URL . "/index.php?url=auth/login");
            exit;
        }
        if ($this->user()['role'] !== 'admin') {
           http_response_code(403);
$this->renderAccessDenied();
exit;

        }
    }

    // LIST users
    public function list() {
        $this->requireAdmin();

        $model = new User();
        $users = $model->all();

        $this->renderBack('users/list', compact('users'));
    }

    // CREATE user (coach/member/admin)
    public function create() {
        $this->requireAdmin();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $role  = $_POST['role'] ?? 'member';

            if (strlen($name) < 3) $errors[] = "Name too short.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
            if (strlen($pass) < 4) $errors[] = "Password too short.";
            if (!in_array($role, ['admin','coach','member'])) $errors[] = "Invalid role.";

            if (empty($errors)) {
                $model = new User();
                if ($model->emailExists($email)) {
                    $errors[] = "Email already exists.";
                } else {
                    $model->create([
                        'name' => $name,
                        'email' => $email,
                        'password' => password_hash($pass, PASSWORD_BCRYPT),
                        'role' => $role
                    ]);

                    header("Location: " . BASE_URL . "/index.php?url=user/list");
                    exit;
                }
            }
        }

        $this->renderBack('users/create', compact('errors'));
    }

    // EDIT user
    public function edit($id) {
        $this->requireAdmin();

        $model = new User();
        $user = $model->find((int)$id);

        if (!$user) {
            echo "User not found";
            return;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role  = $_POST['role'] ?? 'member';

            if (strlen($name) < 3) $errors[] = "Name too short.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
            if (!in_array($role, ['admin','coach','member'])) $errors[] = "Invalid role.";

            // empêcher duplication email
            $existing = $model->findByEmail($email);
            if ($existing && (int)$existing['id'] !== (int)$id) {
                $errors[] = "Email already used by another user.";
            }

            if (empty($errors)) {
                $model->update((int)$id, [
                    'name' => $name,
                    'email' => $email,
                    'role' => $role
                ]);

                header("Location: " . BASE_URL . "/index.php?url=user/list");
                exit;
            }
        }

        $this->renderBack('users/edit', compact('errors','user'));
    }

    // DELETE user
    public function delete($id) {
        $this->requireAdmin();

        // sécurité simple : admin ne supprime pas son compte
        if ((int)$id === (int)$this->user()['id']) {
            header("Location: " . BASE_URL . "/index.php?url=user/list");
            exit;
        }

        $model = new User();
        $model->delete((int)$id);

        header("Location: " . BASE_URL . "/index.php?url=user/list");
        exit;
    }

    private function renderBack(string $view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/backoffice/layouts/header.php";
        require __DIR__ . "/../views/backoffice/$view.php";
        require __DIR__ . "/../views/backoffice/layouts/footer.php";
    }
}
