<h1 class="h3 mb-4">Mes commandes</h1>
<?php if (!$orders): ?><div class="alert alert-info">Vous n'avez pas encore passé de commande.</div><?php else: ?>
<div class="card"><table class="table mb-0 align-middle"><thead class="table-light"><tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th><th>Livraison prévue</th></tr></thead><tbody>
<?php foreach ($orders as $o): $cls = ['en_attente' => 'warning', 'validee' => 'success', 'annulee' => 'secondary'][$o['statut']]; ?>
<tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['date_commande']) ?></td><td><?= money($o['total']) ?></td>
<td><span class="badge text-bg-<?= $cls ?>"><?= e(str_replace('_', ' ', $o['statut'])) ?></span></td><td><?= $o['date_livraison'] ? e(date('d/m/Y', strtotime($o['date_livraison']))) : '—' ?></td></tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?>
