<?php
class AdminProductController extends Controller
{
    public function __construct() { $this->requireRole('admin'); }

    public function index(): void
    {
        $this->view('admin/products/index', ['title' => 'Produits', 'products' => Product::adminList()], 'admin');
    }

    public function form(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $p = $id ? Product::raw($id) : ['id' => 0, 'reference' => '', 'designation' => '', 'description' => '', 'category_id' => '', 'prix' => '', 'prix_promo' => '',
                                         'stock' => 0, 'promo' => 0, 'disponible' => 1, 'photo' => null];
        if (!$p) $this->redirect('admin-products/index');
        $this->view('admin/products/form', ['title' => $id ? 'Modifier le produit' : 'Nouveau produit', 'p' => $p, 'cats' => Category::all(), 'errors' => []], 'admin');
    }

    public function save(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $old = $id ? Product::raw($id) : null;
        $d = [
            'reference'   => trim($_POST['reference'] ?? ''),
            'designation' => trim($_POST['designation'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'prix'        => (float)str_replace(',', '.', $_POST['prix'] ?? '0'),
            'prix_promo'  => ($_POST['prix_promo'] ?? '') !== '' ? (float)str_replace(',', '.', $_POST['prix_promo']) : null,
            'stock'       => max(0, (int)($_POST['stock'] ?? 0)),
            'promo'       => isset($_POST['promo']) ? 1 : 0,
            'disponible'  => isset($_POST['disponible']) ? 1 : 0,
            'photo'       => $old['photo'] ?? null,
        ];
        $errors = [];
        if ($d['reference'] === '' || $d['designation'] === '') $errors[] = 'Référence et désignation obligatoires.';
        if (!Category::find($d['category_id'])) $errors[] = 'Catégorie invalide.';
        if ($d['prix'] <= 0) $errors[] = 'Le prix doit être positif.';
        if ($d['promo'] && ($d['prix_promo'] === null || $d['prix_promo'] <= 0 || $d['prix_promo'] >= $d['prix'])) $errors[] = 'Prix promo requis et inférieur au prix normal.';
        if (!$errors) $d['photo'] = $this->upload($d['photo'], $errors);
        if (!$errors) {
            try { Product::save($d, $id ?: null); flash('success', 'Produit enregistré.'); $this->redirect('admin-products/index'); }
            catch (PDOException $e) { $errors[] = 'Cette référence existe déjà.'; }
        }
        $d['id'] = $id;
        $this->view('admin/products/form', ['title' => 'Produit', 'p' => $d, 'cats' => Category::all(), 'errors' => $errors], 'admin');
    }

    public function delete(): void
    {
        $this->checkCsrf();
        try { Product::delete((int)($_POST['id'] ?? 0)); flash('success', 'Produit supprimé.'); }
        catch (PDOException $e) { flash('danger', 'Suppression impossible : produit présent dans des commandes (mettez-le plutôt « indisponible »).'); }
        $this->redirect('admin-products/index');
    }

    /** Upload sécurisé : taille, type MIME réel (finfo), extension imposée, nom aléatoire. */
    private function upload(?string $current, array &$errors): ?string
    {
        $f = $_FILES['photo'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return $current;
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) { $errors[] = 'Photo invalide (2 Mo max).'; return $current; }
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])] ?? null;
        if (!$ext) { $errors[] = 'Formats acceptés : JPG, PNG, WEBP.'; return $current; }
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], ROOT . '/public/uploads/' . $name);
        if ($current) @unlink(ROOT . '/public/uploads/' . basename($current));
        return $name;
    }
}
