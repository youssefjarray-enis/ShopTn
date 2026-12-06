<?php
class AuthController extends Controller
{
    public function login(): void
    {
        $err = null;
        if ($this->isPost()) {
            $this->checkCsrf();
            $u = User::findByEmail(trim($_POST['email'] ?? ''));
            if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
                $this->startSession($u);
                flash('success', 'Bienvenue ' . $u['nom'] . ' !');
                $this->redirect($u['role'] === 'admin' ? 'admin/dashboard' : 'shop/index');
            }
            $err = 'E-mail ou mot de passe incorrect.';
        }
        $this->view('auth/login', ['title' => 'Connexion', 'err' => $err]);
    }

    public function register(): void
    {
        $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $nom = trim($_POST['nom'] ?? ''); $email = trim($_POST['email'] ?? '');
            $pw = $_POST['password'] ?? ''; $pw2 = $_POST['password2'] ?? '';
            if (strlen($nom) < 2)                          $errors[] = 'Nom trop court.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))   $errors[] = 'E-mail invalide.';
            if (strlen($pw) < 8)                              $errors[] = 'Mot de passe : 8 caractères minimum.';
            if ($pw !== $pw2)                                 $errors[] = 'Les mots de passe ne correspondent pas.';
            if (!$errors && User::findByEmail($email))        $errors[] = 'Cet e-mail est déjà utilisé.';
            if (!$errors) {
                $id = User::create($nom, $email, $pw);
                $this->startSession(['id' => $id, 'nom' => $nom, 'email' => strtolower($email), 'role' => 'client']);
                flash('success', 'Compte créé, bienvenue !');
                $this->redirect('shop/index');
            }
        }
        $this->view('auth/register', ['title' => 'Inscription', 'errors' => $errors]);
    }

    public function logout(): void
    {
        $this->checkCsrf();
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('info', 'Vous êtes déconnecté(e).');
        $this->redirect('shop/index');
    }
}
