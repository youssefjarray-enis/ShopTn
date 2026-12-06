<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? '') ?> · Back Office</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="public/css/style.css" rel="stylesheet"></head>
<body class="bg-light">
<?php $cur = explode('/', $_GET['r'] ?? '')[0]; $nav = [
  ['admin', 'admin/dashboard', 'speedometer2', 'Tableau de bord'], ['admin-products', 'admin-products/index', 'box-seam', 'Produits'],
  ['admin-categories', 'admin-categories/index', 'tags', 'Catégories'], ['admin-orders', 'admin-orders/index', 'receipt', 'Commandes']]; ?>
<div class="d-lg-flex min-vh-100">
  <aside class="admin-side p-3">
    <div class="fs-5 fw-bold mb-4 text-white"><i class="bi bi-bag-heart-fill"></i> <?= e(config('site_name')) ?> <small class="opacity-75">Admin</small></div>
    <nav class="nav flex-lg-column gap-1">
      <?php foreach ($nav as [$k, $r, $ic, $label]): ?>
        <a class="nav-link <?= $cur === $k ? 'active' : '' ?>" href="<?= url($r) ?>"><i class="bi bi-<?= $ic ?> me-2"></i><?= $label ?></a>
      <?php endforeach; ?>
      <a class="nav-link" href="<?= url('shop/index') ?>"><i class="bi bi-shop me-2"></i>Voir la boutique</a>
      <form method="post" action="<?= url('admin/logout') ?>" class="mt-lg-4"><?= csrf_field() ?><button class="nav-link btn btn-link text-start w-100"><i class="bi bi-box-arrow-left me-2"></i>Déconnexion</button></form>
    </nav>
  </aside>
  <main class="flex-grow-1 p-4">
    <h1 class="h3 mb-4"><?= e($title ?? '') ?></h1>
    <?php if ($f = flash()): ?><div class="alert alert-<?= e($f[0]) ?> alert-dismissible fade show"><?= e($f[1]) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
