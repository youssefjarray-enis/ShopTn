<?php
class AdminController extends Controller
{
    public function login(): void
    {
        $err = null;
        if ($this->isPost()) {
            $this->checkCsrf();
            $u = User::findByEmail(trim($_POST['email'] ?? ''));
            if ($u && $u['role'] === 'admin' && password_verify($_POST['password'] ?? '', $u['password'])) {
                $this->startSession($u);
                $this->redirect('admin/dashboard');
            }
            $err = 'Identifiants administrateur invalides.';
        }
        $this->view('admin/login', ['err' => $err, 'title' => 'Administration'], 'bare');
    }

    public function dashboard(): void
    {
        $this->requireRole('admin');
        $this->view('admin/dashboard', ['title' => 'Tableau de bord', 'stats' => Product::stats(), 'orders' => array_slice(Order::all(), 0, 5)], 'admin');
    }

    public function logout(): void
    {
        $this->checkCsrf();
        $_SESSION = []; session_destroy(); session_start();
        $this->redirect('admin/login');
    }
}
