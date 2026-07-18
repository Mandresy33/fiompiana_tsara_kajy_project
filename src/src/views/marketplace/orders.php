<div class="container mt-4">
  <header class="mb-4">
    <h1>Mes commandes</h1>
    <p class="text-muted">Historique de vos commandes sur la marketplace.</p>
  </header>

  <?php if (empty($orders)): ?>
    <div class="alert alert-info" role="status">Vous n'avez aucune commande pour le moment.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped">
        <caption>Historique des commandes</caption>
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Magasin</th>
            <th scope="col">Date</th>
            <th scope="col">Lignes</th>
            <th scope="col">Montant</th>
            <th scope="col">Statut</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><?= (int)$o['id'] ?></td>
              <td><?= htmlspecialchars($o['store_name']) ?></td>
              <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($o['order_date'] ?? '')) ) ?></td>
              <td><?= (int)($o['nb_lines'] ?? 0) ?></td>
              <td><?= number_format((float)($o['computed_total'] ?? $o['total_amount'] ?? 0), 0, ',', ' ') ?> Ar</td>
              <td><?= ($o['paid'] ? 'Payée' : 'En attente') ?></td>
              <td><a href="/marketplace/orders/<?= (int)$o['id'] ?>" class="btn btn-sm btn-primary">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <a href="/marketplace" class="btn btn-secondary mt-3">Retour aux magasins</a>
</div>
