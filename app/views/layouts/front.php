<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? '') ?> · <?= e(config('site_name')) ?></title>
  <meta name="csrf" content="<?= e(csrf_token()) ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<?php $u = $_SESSION['user'] ?? null; ?>
<nav class="navbar navbar-expand-lg navbar-shop sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= url('shop/index') ?>"><i class="bi bi-bag-heart-fill"></i> <?= e(config('site_name')) ?></a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav"><i class="bi bi-list text-white fs-2"></i></button>
    <div class="collapse navbar-collapse" id="nav">
      <form class="d-flex mx-lg-4 flex-grow-1 my-2 my-lg-0" action="index.php" method="get">
        <input type="hidden" name="r" value="shop/index">
        <input class="form-control search-input" name="q" type="search" placeholder="Rechercher un produit…" value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-accent ms-2" aria-label="Rechercher"><i class="bi bi-search"></i></button>
      </form>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= url('shop/index', ['promo' => 1]) ?>"><i class="bi bi-lightning-charge-fill text-warning"></i> Promotions</a></li>
        <li class="nav-item"><a class="nav-link position-relative" href="<?= url('cart/index') ?>"><i class="bi bi-cart3"></i> Panier
          <span id="cart-count" class="badge rounded-pill bg-warning text-dark"><?= cart_count() ?></span></a></li>
        <?php if ($u && $u['role'] === 'client'): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= e($u['nom']) ?></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= url('order/mine') ?>">Mes commandes</a></li>
              <li><form method="post" action="<?= url('auth/logout') ?>"><?= csrf_field() ?><button class="dropdown-item">Déconnexion</button></form></li>
            </ul>
          </li>
        <?php elseif ($u): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('admin/dashboard') ?>"><i class="bi bi-speedometer2"></i> Admin</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('auth/login') ?>">Connexion</a></li>
          <li class="nav-item"><a class="btn btn-accent btn-sm" href="<?= url('auth/register') ?>">Inscription</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
  <?php if ($f = flash()): ?><div class="alert alert-<?= e($f[0]) ?> alert-dismissible fade show"><?= e($f[1]) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
  <?= $content ?>
</main>
<footer class="footer-shop mt-5 py-4 text-center">
  <div class="container small">© <?= date('Y') ?> <?= e(config('site_name')) ?> — ENIS · GI2 · Techniques et Langages Internet 2 ·
    <a href="<?= url('admin/login') ?>">Espace admin</a></div>
</footer>
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toasts"></div>
<script>window.APP = { logged: <?= $u && $u['role'] === 'client' ? 'true' : 'false' ?>, loginUrl: <?= json_encode(url('auth/login')) ?>, currency: <?= json_encode(config('currency')) ?>, perPage: <?= (int)config('per_page') ?> };</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="public/js/app.js"></script>
</body>
</html>
