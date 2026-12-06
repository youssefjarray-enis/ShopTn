<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= url('admin-categories/save') ?>" class="card p-4" style="max-width:640px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
  <div class="mb-3"><label class="form-label">Code *</label><input name="code" maxlength="20" class="form-control" value="<?= e($c['code']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Nom *</label><input name="nom" class="form-control" value="<?= e($c['nom']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control"><?= e($c['description']) ?></textarea></div>
  <div><button class="btn btn-accent">Enregistrer</button> <a class="btn btn-outline-secondary" href="<?= url('admin-categories/index') ?>">Annuler</a></div>
</form>
