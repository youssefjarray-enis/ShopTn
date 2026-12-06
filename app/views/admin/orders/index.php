<div class="btn-group mb-3">
<?php foreach ([null => 'Toutes', 'en_attente' => 'En attente', 'validee' => 'Validées', 'annulee' => 'Annulées'] as $k => $l): ?>
  <a class="btn btn-outline-primary <?= ($statut ?? null) === ($k ?: null) ? 'active' : '' ?>" href="<?= url('admin-orders/index', $k ? ['statut' => $k] : []) ?>"><?= $l ?></a>
<?php endforeach; ?></div>
<div class="card"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>N°</th><th>Date</th><th>Client</th><th>Total</th><th>Statut</th><th></th></tr></thead><tbody>
<?php foreach ($orders as $o): $cls = ['en_attente' => 'warning', 'validee' => 'success', 'annulee' => 'secondary'][$o['statut']]; ?>
<tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['date_commande']) ?></td><td><?= e($o['client']) ?><br><small class="text-muted"><?= e($o['email']) ?></small></td><td><?= money($o['total']) ?></td>
<td><span class="badge text-bg-<?= $cls ?>"><?= e(str_replace('_', ' ', $o['statut'])) ?></span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin-orders/show', ['id' => $o['id']]) ?>">Détails</a></td></tr>
<?php endforeach; if (!$orders): ?><tr><td colspan="6" class="text-muted p-3">Aucune commande.</td></tr><?php endif; ?></tbody></table></div>
