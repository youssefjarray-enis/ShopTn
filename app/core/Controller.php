<?php
abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'front'): void
    {
        extract($data);
        ob_start();
        require APP . "/views/$view.php";
        $content = ob_get_clean();
        require APP . "/views/layouts/$layout.php";
    }

    protected function json($data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $route, array $q = []): never
    {
        header('Location: ' . url($route, $q));
        exit;
    }

    protected function user(): ?array { return $_SESSION['user'] ?? null; }

    protected function requireRole(string $role): void
    {
        $u = $this->user();
        if (!$u || $u['role'] !== $role) {
            flash('warning', 'Veuillez vous connecter.');
            $this->redirect($role === 'admin' ? 'admin/login' : 'auth/login');
        }
    }

    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

    protected function checkCsrf(): void
    {
        $t = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)$t)) {
            http_response_code(419);
            exit('Jeton CSRF invalide. Rechargez la page.');
        }
    }

    protected function startSession(array $u): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'nom' => $u['nom'], 'email' => $u['email'], 'role' => $u['role']];
    }
}
