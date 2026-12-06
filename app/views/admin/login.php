<div class="row justify-content-center"><div class="col-md-4"><div class="card p-4 shadow">
  <div class="text-center mb-3"><i class="bi bi-shield-lock-fill display-5 text-primary"></i><h1 class="h4 mt-2">Back Office</h1></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" action="<?= url('admin/login') ?>"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" required autofocus></div>
    <div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-accent w-100">Connexion</button>
  </form>
  <a class="small text-center mt-3" href="<?= url('shop/index') ?>">← Retour à la boutique</a>
</div></div></div>
