<div class="row g-4"><div class="col-lg-8"><div class="card"><table class="table mb-0 align-middle"><thead class="table-light"><tr><th>Produit</th><th class="text-end">Prix</th><th class="text-end">Qté</th><th class="text-end">Montant</th></tr></thead><tbody>
<?php foreach ($o['items'] as $i): ?><tr><td><?= e($i['designation']) ?></td><td class="text-end"><?= money($i['prix_unitaire']) ?></td><td class="text-end"><?= (int)$i['quantite'] ?></td><td class="text-end"><?= money($i['quantite'] * $i['prix_unitaire']) ?></td></tr><?php endforeach; ?>
</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= money($o['total']) ?></th></tr></tfoot></table></div></div>
<div class="col-lg-4"><div class="card p-3">
  <p class="mb-1"><strong>Client :</strong> <?= e($o['client']) ?></p><p class="mb-1"><strong>E-mail :</strong> <?= e($o['email']) ?></p>
  <p class="mb-1"><strong>Date :</strong> <?= e($o['date_commande']) ?></p><p><strong>Statut :</strong> <?= e(str_replace('_', ' ', $o['statut'])) ?></p>
  <?php if ($o['date_livraison']): ?><p><strong>Livraison :</strong> <?= e(date('d/m/Y', strtotime($o['date_livraison']))) ?></p><?php endif; ?>
  <?php if ($o['statut'] === 'en_attente'): ?>
  <form method="post" action="<?= url('admin-orders/validate') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
    <label class="form-label">Date de livraison</label><input type="date" name="date_livraison" class="form-control mb-2" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
    <button class="btn btn-success w-100"><i class="bi bi-envelope-check"></i> Valider et notifier le client</button></form>
  <form method="post" action="<?= url('admin-orders/cancel') ?>" class="mt-2" onsubmit="return confirm('Annuler cette commande ?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><button class="btn btn-outline-danger w-100">Annuler</button></form>
  <?php endif; ?>
</div></div></div>
