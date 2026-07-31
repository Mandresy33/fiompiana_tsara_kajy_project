<?php
// src/views/marketplace/order_detail.php
// Variables : $order, $lines
?>
<div class="market-order-detail">

    <a href="/marketplace/orders" class="market-back-link">← Retour à mes commandes</a>

    <header class="market-order-detail__header">
        <div>
            <span class="market-pill">Commande #<?= (int)$order['id'] ?></span>
            <h1>Commande chez <?= htmlspecialchars($order['store_name']) ?></h1>
            <p>
                Passée le <?= htmlspecialchars(date('d/m/Y \à H:i', strtotime($order['order_date'] ?? ''))) ?>
                — <?= htmlspecialchars($order['store_localisation'] ?? 'localisation non précisée') ?>
            </p>
        </div>
        <span class="market-order-badge <?= !empty($order['paid']) ? 'market-order-badge--paid' : 'market-order-badge--pending' ?>">
            <?= !empty($order['paid']) ? 'Payée' : 'En attente de paiement' ?>
        </span>
    </header>

    <div class="market-order-detail__panel">
        <?php if (empty($lines)): ?>
            <div class="market-empty" role="status">Aucun article trouvé pour cette commande.</div>
        <?php else: ?>
            <table class="market-order-table">
                <caption>Détail des articles commandés</caption>
                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Prix unitaire</th>
                        <th scope="col" class="text-end">Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($lines as $line): ?>
                        <?php $total += (float)($line['total'] ?? ((float)$line['quantity'] * (float)$line['unit_price'])); ?>
                        <tr>
                            <td>
                                <div class="market-order-detail__product">
                                    <?php if (!empty($line['url_image'])): ?>
                                        <img class="market-order-detail__thumb" src="<?= htmlspecialchars($line['url_image']) ?>" alt="">
                                    <?php else: ?>
                                        <span class="market-order-detail__thumb" aria-hidden="true"></span>
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($line['product_name']) ?></span>
                                </div>
                            </td>
                            <td><?= (int)$line['quantity'] ?></td>
                            <td><?= number_format((float)$line['unit_price'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end"><?= number_format((float)($line['total'] ?? ((float)$line['quantity'] * (float)$line['unit_price'])), 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end"><?= number_format($total, 0, ',', ' ') ?> Ar</th>
                    </tr>
                </tfoot>
            </table>
        <?php endif; ?>

        <div class="market-order-detail__actions">
            <a href="/marketplace/orders" class="market-btn market-btn--ghost">Retour à mes commandes</a>
            <a href="/marketplace" class="market-btn market-btn--primary">Continuer mes achats</a>
        </div>
    </div>
</div>
