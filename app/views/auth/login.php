<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4 shadow-sm">
  <h1 class="h4 mb-3">Connexion</h1>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" action="<?= url('auth/login') ?>"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="<?= old('email') ?>" required autofocus></div>
    <div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-accent w-100">Se connecter</button>
  </form>
  <p class="small text-center mt-3 mb-0">Nouveau client ? <a href="<?= url('auth/register') ?>">Créer un compte</a></p>
</div></div></div>
