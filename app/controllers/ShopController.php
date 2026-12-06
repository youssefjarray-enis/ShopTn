<?php
class ShopController extends Controller
{
    public function index(): void
    {
        $this->view('shop/index', [
            'title' => 'Catalogue', 'categories' => Category::all(),
            'f' => ['q' => $_GET['q'] ?? '', 'category' => (int)($_GET['category'] ?? 0), 'promo' => !empty($_GET['promo'])],
        ]);
    }

    public function show(): void
    {
        $p = Product::find((int)($_GET['id'] ?? 0));
        if (!$p) { http_response_code(404); $this->notFound(); return; }
        $this->view('shop/show', ['title' => $p['designation'], 'p' => $p, 'related' => Product::related((int)$p['category_id'], $p['id'])]);
    }

    public function notFound(): void
    {
        $this->view('shop/404', ['title' => 'Page introuvable']);
    }
}
