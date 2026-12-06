<div class="d-flex justify-content-end mb-3"><a class="btn btn-accent" href="<?= url('admin-products/form') ?>"><i class="bi bi-plus-lg"></i> Nouveau produit</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead class="table-light"><tr><th>Photo</th><th>Réf.</th><th>Désignation</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>État</th><th></th></tr></thead><tbody>
<?php foreach ($products as $p): ?>
<tr><td><img src="<?= $p['photo'] ? 'public/uploads/' . e($p['photo']) : 'public/img/placeholder.svg' ?>" class="thumb" alt=""></td>
<td><?= e($p['reference']) ?></td><td><?= e($p['designation']) ?></td><td><?= e($p['category']) ?></td>
<td><?= money($p['prix']) ?><?= $p['promo'] ? '<br><small class="text-danger">Promo : ' . money($p['prix_promo']) . '</small>' : '' ?></td>
<td><span class="badge text-bg-<?= $p['stock'] <= 5 ? 'danger' : 'light' ?>"><?= (int)$p['stock'] ?></span></td>
<td><?= $p['disponible'] ? '<span class="badge text-bg-success">Disponible</span>' : '<span class="badge text-bg-secondary">Indisponible</span>' ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin-products/form', ['id' => $p['id']]) ?>"><i class="bi bi-pencil"></i></a>
<form class="d-inline" method="post" action="<?= url('admin-products/delete') ?>" onsubmit="return confirm('Supprimer ce produit ?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>
