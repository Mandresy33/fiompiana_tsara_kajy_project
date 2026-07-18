<div class="container mt-4">
    <header class="mb-4">
        <p class="text-muted mb-1">
            <a href="/marketplace/orders">&larr; Retour à mes commandes</a>
        </p>
        <h1>Commande #<?= (int)$order['id'] ?></h1>
        <p class="text-muted">
            Passée le <?= htmlspecialchars(date('d/m/Y \à H:i', strtotime($order['order_date'] ?? ''))) ?>
            chez <strong><?= htmlspecialchars($order['store_name']) ?></strong>
            (<?= htmlspecialchars($order['store_localisation'] ?? '—') ?>)
        </p>
    </header>

    <div class="order-status mb-4">
        <span class="badge <?= $order['paid'] ? 'badge-success' : 'badge-warning' ?>">
            <?= $order['paid'] ? 'Payée' : 'En attente de paiement' ?>
        </span>
    </div>

    <?php if (empty($lines)): ?>
        <div class="alert alert-info" role="status">Aucun article trouvé pour cette commande.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <caption>Détail des articles commandés</caption>
                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Prix unitaire</th>
                        <th scope="col">Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($lines as $line): ?>
                        <?php $total += (float)($line['total'] ?? 0); ?>
                        <tr>
                            <td><?= htmlspecialchars($line['product_name']) ?></td>
                            <td><?= (int)$line['quantity'] ?></td>
                            <td><?= number_format((float)$line['unit_price'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format((float)$line['total'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th><?= number_format($total, 0, ',', ' ') ?> Ar</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="/marketplace/orders" class="btn btn-secondary">Retour à mes commandes</a>
        <a href="/marketplace" class="btn btn-primary">Continuer mes achats</a>
    </div>
</div>

<style>
.badge{display:inline-block;padding:.35em .75em;border-radius:999px;font-size:.85rem;font-weight:600;}
.badge-success{background:#d4edda;color:#155724;}
.badge-warning{background:#fff3cd;color:#856404;}
.text-end{text-align:right;}
</style>
