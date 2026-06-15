<div class="sdash">

    <div class="sdash__topbar">
        <h2 class="sdash__title">IREO TOERAM-PIVAROTANAO</h2>
        <div class="sdash__search">
            <span class="sdash__search-icon"><img src="/assets/images/icon/search.svg" alt=""></span>
            <input type="text" id="storeSearch" placeholder="Hitady" class="sdash__search-input">
        </div>
    </div>

    <div class="sdash__grid" id="storeGrid">
        <?php foreach ($stores as $store): ?>
        <div class="sdash__card" data-name="<?= htmlspecialchars(strtolower($store['name'])) ?>">

            <!-- ← Seule l'image est cliquable -->
            <a href="/store/<?= $store['id'] ?>" class="sdash__card-link">
                <div class="sdash__card-img"></div>
            </a>

            <div class="sdash__card-footer">
                <span class="sdash__card-name"><?= htmlspecialchars($store['name']) ?></span>
                <div class="sdash__card-actions">
                    <a href="/supplier/store/<?= $store['id'] ?>/edit"
                       class="sdash__action-btn" title="Modifier"
                       onclick="event.stopPropagation()">
                        <img src="/assets/images/icon/pencil.svg" alt="Edit" style="width:16px;height:16px;">
                    </a>
                    <form method="POST" action="/supplier/store/<?= $store['id'] ?>/delete"
                          onsubmit="return confirm('Supprimer ce magasin ?')"
                          style="display:inline"
                          onclick="event.stopPropagation()">
                        <button type="submit" class="sdash__action-btn sdash__action-btn--delete" title="Supprimer">
                            <img src="/assets/images/icon/trash.svg" alt="Delete" style="width:16px;height:16px;">
                        </button>
                    </form>
                    <button class="sdash__action-btn" title="Plus"
                            onclick="event.stopPropagation()">
                        <img src="/assets/images/icon/ellipsis.svg" alt="More" style="width:16px;height:16px;">
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($stores)): ?>
        <p class="sdash__empty">Aucun magasin pour l'instant.</p>
        <?php endif; ?>
    </div>

    <a href="/supplier/store/new" class="sdash__add-btn" title="Nouveau magasin">
        <img src="/assets/images/icon/plus.svg" alt="">
    </a>

</div>

<script>
document.getElementById('storeSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.sdash__card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? '' : 'none';
    });
});
</script>