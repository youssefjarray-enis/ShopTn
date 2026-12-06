<div class="row g-3 mb-4">
<?php foreach ([['Produits', $stats['products'], 'box-seam', 'primary'], ['Catégories', $stats['categories'], 'tags', 'info'], ['Clients', $stats['clients'], 'people', 'success'],
  ['Commandes en attente', $stats['pending'], 'hourglass-split', 'warning'], ['Stock faible (≤5)', $stats['low_stock'], 'exclamation-triangle', 'danger']] as [$l, $v, $ic, $c]): ?>
  <div class="col-6 col-lg"><div class="card p-3 stat"><div class="text-<?= $c ?> fs-3"><i class="bi bi-<?= $ic ?>"></i></div><div class="fs-3 fw-bold"><?= (int)$v ?></div><div class="small text-muted"><?= $l ?></div></div></div>
<?php endforeach; ?></div>
<div class="card"><div class="card-header bg-white fw-semibold">Dernières commandes</div>
<table class="table mb-0"><tbody><?php foreach ($orders as $o): ?>
<tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['client']) ?></td><td><?= money($o['total']) ?></td><td><?= e($o['statut']) ?></td><td class="text-end"><a href="<?= url('admin-orders/show', ['id' => $o['id']]) ?>">Voir</a></td></tr>
<?php endforeach; if (!$orders): ?><tr><td class="text-muted p-3">Aucune commande.</td></tr><?php endif; ?></tbody></table></div>
