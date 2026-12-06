<?php
class AdminCategoryController extends Controller
{
    public function __construct() { $this->requireRole('admin'); }

    public function index(): void
    {
        $this->view('admin/categories/index', ['title' => 'Catégories', 'categories' => Category::all()], 'admin');
    }

    public function form(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $c = $id ? Category::find($id) : ['id' => 0, 'code' => '', 'nom' => '', 'description' => ''];
        if (!$c) $this->redirect('admin-categories/index');
        $this->view('admin/categories/form', ['title' => $id ? 'Modifier la catégorie' : 'Nouvelle catégorie', 'c' => $c, 'errors' => []], 'admin');
    }

    public function save(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $d = ['code' => strtoupper(trim($_POST['code'] ?? '')), 'nom' => trim($_POST['nom'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
        $errors = [];
        if ($d['code'] === '' || strlen($d['code']) > 20) $errors[] = 'Code obligatoire (20 caractères max).';
        if ($d['nom'] === '') $errors[] = 'Nom obligatoire.';
        if (!$errors) {
            try { Category::save($d, $id ?: null); flash('success', 'Catégorie enregistrée.'); $this->redirect('admin-categories/index'); }
            catch (PDOException $e) { $errors[] = 'Ce code existe déjà.'; }
        }
        $this->view('admin/categories/form', ['title' => 'Catégorie', 'c' => $d + ['id' => $id], 'errors' => $errors], 'admin');
    }

    public function delete(): void
    {
        $this->checkCsrf();
        try { Category::delete((int)($_POST['id'] ?? 0)); flash('success', 'Catégorie supprimée.'); }
        catch (PDOException $e) { flash('danger', 'Suppression impossible : la catégorie contient des produits.'); }
        $this->redirect('admin-categories/index');
    }
}
