<?php
// app/controllers/AuthController.php

class AuthController {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $errors = [];
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email.";
            }
            if (strlen($password) < 4) {
                $errors[] = "Password too short.";
            }

            if (empty($errors)) {
                $userModel = new User();
                $user = $userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION[SESSION_USER] = [
                        'id'    => $user['id'],
                        'name'  => $user['name'],
                        'email' => $user['email'],
                        'role'  => $user['role'], // admin | coach | member
                    ];

                    // Redirection selon rôle
                    if ($user['role'] === 'admin') {
                        header("Location: " . BASE_URL . "/index.php?url=user/list");
                    } else if ($user['role'] === 'coach') {
                        header("Location: " . BASE_URL . "/index.php?url=activity/list");
                    } else {
                        header("Location: " . BASE_URL . "/index.php?url=activity/list");
                    }
                    exit;
                } else {
                    $errors[] = "Email or password incorrect.";
                }
            }

            // afficher view login avec erreurs
            $this->renderFront('auth/login', ['errors' => $errors]);
            return;
        }

        $this->renderFront('auth/login');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $role  = $_POST['role'] ?? 'member'; // default adhérent

            $errors = [];
            if (strlen($name) < 3) $errors[] = "Name too short.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
            if (strlen($pass) < 4) $errors[] = "Password too short.";
            if (!in_array($role, ['admin','coach','member'])) $errors[] = "Invalid role.";

            if (empty($errors)) {
                $userModel = new User();
                if ($userModel->emailExists($email)) {
                    $errors[] = "Email already used.";
                } else {
                    $userModel->create([
                        'name' => $name,
                        'email' => $email,
                        'password' => password_hash($pass, PASSWORD_BCRYPT),
                        'role' => $role
                    ]);
                    header("Location: " . BASE_URL . "/index.php?url=auth/login");
                    exit;
                }
            }

            $this->renderFront('auth/register', ['errors' => $errors]);
            return;
        }

        $this->renderFront('auth/register');
    }

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "/index.php?url=auth/login");
        exit;
    }

    // ----- mini renderers (front/back templates) -----
    private function renderFront(string $view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/frontoffice/layouts/header.php";
        require __DIR__ . "/../views/frontoffice/$view.php";
        require __DIR__ . "/../views/frontoffice/layouts/footer.php";
    }
}
