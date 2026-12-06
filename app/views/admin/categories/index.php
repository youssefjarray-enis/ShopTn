<div class="d-flex justify-content-end mb-3"><a class="btn btn-accent" href="<?= url('admin-categories/form') ?>"><i class="bi bi-plus-lg"></i> Nouvelle catégorie</a></div>
<div class="card"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Code</th><th>Nom</th><th>Description</th><th>Produits</th><th></th></tr></thead><tbody>
<?php foreach ($categories as $c): ?>
<tr><td><code><?= e($c['code']) ?></code></td><td><?= e($c['nom']) ?></td><td class="text-muted"><?= e($c['description']) ?></td><td><?= (int)$c['nb'] ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin-categories/form', ['id' => $c['id']]) ?>"><i class="bi bi-pencil"></i></a>
<form class="d-inline" method="post" action="<?= url('admin-categories/delete') ?>" onsubmit="return confirm('Supprimer cette catégorie ?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
<?php endforeach; ?></tbody></table></div>
