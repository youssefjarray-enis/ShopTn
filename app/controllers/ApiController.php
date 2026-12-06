<?php
/**
 * API REST JSON
 *   GET    products?category=&q=&promo=1&dispo=1&sort=&page=   GET products/{id}   GET categories
 *   GET    cart            POST cart/items {product_id, quantite}
 *   PUT    cart/items/{product_id} {quantite}                  DELETE cart/items/{product_id}
 *   POST   orders (client connecté)                            GET orders (client connecté)
 */
class ApiController extends Controller
{
    public function handle(): void
    {
        $m = $_SERVER['REQUEST_METHOD'];
        $seg = array_values(array_filter(explode('/', trim($_GET['path'] ?? '', '/'))));
        $res = $seg[0] ?? ''; $sub = $seg[1] ?? ''; $id = isset($seg[2]) ? (int)$seg[2] : (is_numeric($sub) ? (int)$sub : 0);

        if ($m !== 'GET' && !hash_equals($_SESSION['csrf'] ?? '', (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
            $this->json(['error' => 'Jeton CSRF invalide'], 419);
        }
        try {
            switch (true) {
                case $m === 'GET'  && $res === 'products' && !$sub:
                    $this->json(Product::search($_GET, (int)($_GET['page'] ?? 1), (int)config('per_page')));
                case $m === 'GET'  && $res === 'products' && $id:
                    $p = Product::find($id) ?? $this->json(['error' => 'Produit introuvable'], 404);
                    $this->json($p);
                case $m === 'GET'  && $res === 'categories':
                    $this->json(Category::all());
                case $m === 'GET'  && $res === 'cart' && !$sub:
                    $this->json($this->cart());
                case $m === 'POST' && $res === 'cart' && $sub === 'items':
                    $this->addToCart(); break;
                case $m === 'PUT'  && $res === 'cart' && $sub === 'items' && $id:
                    $b = $this->input(); $this->setQty($id, (int)($b['quantite'] ?? 0)); $this->json($this->cart());
                case $m === 'DELETE' && $res === 'cart' && $sub === 'items' && $id:
                    unset($_SESSION['cart'][$id]); $this->json($this->cart());
                case $m === 'POST' && $res === 'orders':
                    $this->checkout(); break;
                case $m === 'GET'  && $res === 'orders':
                    $this->json(Order::forUser($this->client()['id']));
                default:
                    $this->json(['error' => 'Route inconnue'], 404);
            }
        } catch (RuntimeException $e) {
            $this->json(['error' => $e->getMessage()], 422);
        } catch (Throwable $e) {
            $this->json(['error' => 'Erreur serveur'], 500);
        }
    }

    private function input(): array
    {
        $j = json_decode(file_get_contents('php://input') ?: '', true);
        return is_array($j) ? $j : [];
    }

    private function client(): array
    {
        $u = $this->user();
        if (!$u || $u['role'] !== 'client') $this->json(['error' => 'Connexion client requise', 'login' => true], 401);
        return $u;
    }

    private function setQty(int $pid, int $q): void
    {
        $p = Product::find($pid);
        if (!$p || !$p['available']) { unset($_SESSION['cart'][$pid]); throw new RuntimeException('Produit indisponible.'); }
        if ($q <= 0) { unset($_SESSION['cart'][$pid]); return; }
        $_SESSION['cart'][$pid] = min($q, $p['stock'], 99);
    }

    private function addToCart(): void
    {
        $b = $this->input();
        $pid = (int)($b['product_id'] ?? 0); $q = max(1, (int)($b['quantite'] ?? 1));
        $this->setQty($pid, ($_SESSION['cart'][$pid] ?? 0) + $q);
        $this->json($this->cart() + ['message' => 'Produit ajouté au panier']);
    }

    /** Construit le contenu du panier à partir de la session (les prix viennent TOUJOURS de la BD). */
    private function cart(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        $prods = Product::byIds(array_keys($cart));
        $lines = []; $total = 0.0; $count = 0;
        foreach ($cart as $pid => $q) {
            if (!isset($prods[$pid]) || !$prods[$pid]['available']) { unset($_SESSION['cart'][$pid]); continue; }
            $p = $prods[$pid]; $q = min((int)$q, $p['stock']); $_SESSION['cart'][$pid] = $q;
            $amount = round($p['prix_final'] * $q, 3);
            $lines[] = ['id' => $pid, 'designation' => $p['designation'], 'photo_url' => $p['photo_url'], 'prix' => $p['prix_final'],
                        'quantite' => $q, 'stock' => $p['stock'], 'montant' => $amount, 'prix_final' => $p['prix_final']];
            $total += $amount; $count += $q;
        }
        return ['lines' => $lines, 'total' => round($total, 3), 'count' => $count];
    }

    private function checkout(): void
    {
        $u = $this->client();
        $cart = $this->cart();
        if (!$cart['lines']) throw new RuntimeException('Votre panier est vide.');
        $oid = Order::create($u['id'], $cart['lines']);
        $_SESSION['cart'] = [];
        $this->json(['order_id' => $oid, 'message' => 'Commande enregistrée. Vous serez informé(e) par e-mail après validation.'], 201);
    }
}
