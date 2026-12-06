<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" action="<?= url('admin-products/save') ?>" class="card p-4"><?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
<div class="row g-3">
  <div class="col-md-4"><label class="form-label">Référence *</label><input name="reference" class="form-control" value="<?= e($p['reference']) ?>" required></div>
  <div class="col-md-8"><label class="form-label">Désignation *</label><input name="designation" class="form-control" value="<?= e($p['designation']) ?>" required></div>
  <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control"><?= e($p['description']) ?></textarea></div>
  <div class="col-md-4"><label class="form-label">Catégorie *</label><select name="category_id" class="form-select" required><option value="">—</option>
    <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$p['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label class="form-label">Prix (<?= e(config('currency')) ?>) *</label><input name="prix" type="number" step="0.001" min="0" class="form-control" value="<?= e($p['prix']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Prix promo</label><input name="prix_promo" type="number" step="0.001" min="0" class="form-control" value="<?= e($p['prix_promo']) ?>"></div>
  <div class="col-md-2"><label class="form-label">Stock</label><input name="stock" type="number" min="0" class="form-control" value="<?= (int)$p['stock'] ?>"></div>
  <div class="col-md-6"><label class="form-label">Photo (JPG/PNG/WEBP, 2 Mo)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control">
    <?php if (!empty($p['photo'])): ?><img src="public/uploads/<?= e($p['photo']) ?>" class="thumb mt-2" alt=""><?php endif; ?></div>
  <div class="col-md-6 d-flex align-items-center gap-4 pt-3">
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="disponible" id="d" <?= $p['disponible'] ? 'checked' : '' ?>><label class="form-check-label" for="d">Disponible</label></div>
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="promo" id="pr" <?= $p['promo'] ? 'checked' : '' ?>><label class="form-check-label" for="pr">En promotion</label></div>
  </div>
</div>
<div class="mt-4"><button class="btn btn-accent">Enregistrer</button> <a class="btn btn-outline-secondary" href="<?= url('admin-products/index') ?>">Annuler</a></div>
</form>
