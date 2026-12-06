<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= url('shop/index') ?>">Catalogue</a></li>
  <li class="breadcrumb-item"><a href="<?= url('shop/index', ['category' => $p['category_id']]) ?>"><?= e($p['category']) ?></a></li><li class="breadcrumb-item active"><?= e($p['designation']) ?></li></ol></nav>
<div class="row g-4">
  <div class="col-md-5"><div class="card p-3 position-relative">
    <?php if ($p['promo']): ?><span class="badge badge-promo">-<?= $p['discount'] ?>%</span><?php endif; ?>
    <img src="<?= e($p['photo_url']) ?>" class="img-fluid rounded" alt="<?= e($p['designation']) ?>"></div></div>
  <div class="col-md-7">
    <span class="badge text-bg-light"><?= e($p['category']) ?></span>
    <h1 class="h3 mt-2"><?= e($p['designation']) ?></h1>
    <p class="text-muted small">Réf. <?= e($p['reference']) ?></p>
    <div class="mb-3"><span class="price fs-3"><?= money($p['prix_final']) ?></span>
      <?php if ($p['promo']): ?><del class="text-muted ms-2"><?= money($p['prix']) ?></del><?php endif; ?></div>
    <p><?= nl2br(e($p['description'])) ?></p>
    <p><?= $p['available'] ? '<span class="text-success"><i class="bi bi-check-circle-fill"></i> En stock (' . $p['stock'] . ')</span>' : '<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Indisponible</span>' ?></p>
    <?php if ($p['available']): ?>
    <div class="d-flex gap-2 align-items-center">
      <input type="number" id="detail-qty" class="form-control" style="max-width:100px" min="1" max="<?= $p['stock'] ?>" value="1">
      <button class="btn btn-accent btn-lg" data-add="<?= $p['id'] ?>" data-qty-input="#detail-qty"><i class="bi bi-cart-plus"></i> Ajouter au panier</button>
    </div><?php endif; ?>
  </div>
</div>
<?php if ($related): ?><h2 class="h5 mt-5 mb-3">Dans la même catégorie</h2>
<div class="row row-cols-2 row-cols-md-4 g-3">
<?php foreach ($related as $r): ?>
  <div class="col"><a class="card product-card h-100 text-decoration-none text-body" href="<?= url('shop/show', ['id' => $r['id']]) ?>">
    <img src="<?= e($r['photo_url']) ?>" class="card-img-top" alt=""><div class="card-body"><div class="small"><?= e($r['designation']) ?></div><div class="price"><?= money($r['prix_final']) ?></div></div></a></div>
<?php endforeach; ?></div><?php endif; ?>
