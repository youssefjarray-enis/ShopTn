<div class="row justify-content-center"><div class="col-md-6"><div class="card p-4 shadow-sm">
  <h1 class="h4 mb-3">Créer un compte</h1>
  <?php if ($errors): ?><div class="alert alert-danger mb-3"><ul class="mb-0"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post" action="<?= url('auth/register') ?>"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Nom complet</label><input name="nom" class="form-control" value="<?= old('nom') ?>" required></div>
    <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="<?= old('email') ?>" required></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" minlength="8" class="form-control" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Confirmation</label><input type="password" name="password2" minlength="8" class="form-control" required></div></div>
    <button class="btn btn-accent w-100">S'inscrire</button>
  </form>
  <p class="small text-center mt-3 mb-0">Déjà client ? <a href="<?= url('auth/login') ?>">Se connecter</a></p>
</div></div></div>
