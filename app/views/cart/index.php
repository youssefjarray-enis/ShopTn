<h1 class="h3 mb-4"><i class="bi bi-cart3"></i> Mon panier</h1>
<div id="cart-empty" class="text-center py-5 d-none"><i class="bi bi-cart-x display-1 text-muted"></i><p class="mt-3">Votre panier est vide.</p>
  <a class="btn btn-accent" href="<?= url('shop/index') ?>">Découvrir le catalogue</a></div>
<div id="cart-box" class="row g-4 d-none">
  <div class="col-lg-8"><div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0"><thead class="table-light"><tr><th>Produit</th><th class="text-end">Prix</th><th style="width:130px">Quantité</th><th class="text-end">Montant</th><th></th></tr></thead>
    <tbody id="cart-lines"></tbody></table></div></div></div>
  <div class="col-lg-4"><div class="card p-3 cart-summary">
    <h2 class="h5">Récapitulatif</h2>
    <div class="d-flex justify-content-between"><span>Articles</span><strong id="cart-items">0</strong></div>
    <div class="d-flex justify-content-between fs-5 my-2"><span>Total</span><strong id="cart-total" class="price">0</strong></div>
    <button id="btn-checkout" class="btn btn-accent w-100"><i class="bi bi-bag-check"></i> Passer la commande</button>
    <p class="small text-muted mt-2 mb-0">Connexion requise pour valider. Vous recevrez un e-mail à la validation de votre commande.</p>
  </div></div>
</div>
