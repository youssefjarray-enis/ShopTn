<section class="hero mb-4">
  <div><span class="badge bg-warning text-dark mb-2">Nouveautés & bons plans</span>
    <h1 class="display-6 fw-bold">Tout ce qu'il vous faut, livré chez vous.</h1>
    <p class="mb-0 opacity-75">Parcourez le catalogue, filtrez par catégorie et profitez de nos promotions.</p></div>
</section>
<div class="row g-4">
  <aside class="col-lg-3">
    <div class="card filter-card p-3" id="filters" data-promo="<?= $f['promo'] ? 1 : 0 ?>">
      <label class="form-label fw-semibold">Recherche</label>
      <input id="f-q" class="form-control mb-3" placeholder="Nom, référence…" value="<?= e($f['q']) ?>">
      <label class="form-label fw-semibold">Catégorie</label>
      <div class="list-group list-group-flush mb-3" id="f-cats">
        <button type="button" class="list-group-item list-group-item-action <?= $f['category'] ? '' : 'active' ?>" data-cat="0">Toutes les catégories</button>
        <?php foreach ($categories as $c): ?>
          <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between <?= $f['category'] === (int)$c['id'] ? 'active' : '' ?>" data-cat="<?= (int)$c['id'] ?>">
            <?= e($c['nom']) ?> <span class="badge text-bg-light"><?= (int)$c['nb'] ?></span></button>
        <?php endforeach; ?>
      </div>
      <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="f-promo" <?= $f['promo'] ? 'checked' : '' ?>><label class="form-check-label" for="f-promo">En promotion</label></div>
      <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="f-dispo"><label class="form-check-label" for="f-dispo">Disponibles uniquement</label></div>
      <label class="form-label fw-semibold">Trier par</label>
      <select id="f-sort" class="form-select"><option value="">Nouveautés</option><option value="prix_asc">Prix croissant</option><option value="prix_desc">Prix décroissant</option></select>
    </div>
  </aside>
  <section class="col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Produits <span id="result-count" class="text-muted fw-normal"></span></h2></div>
    <div id="products" class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3"></div>
    <nav class="mt-4"><ul id="pager" class="pagination justify-content-center"></ul></nav>
  </section>
</div>
