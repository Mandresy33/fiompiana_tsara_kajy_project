<section class="reg">
  <div class="reg__card">

    <h1 class="reg__title">e-ompy</h1>
    <div class="reg__title-line"></div>

    <?php if ($error): ?>
      <div class="reg__error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="reg__form" method="POST" action="/register">

      <!-- Ligne 1 : Nom + Prénom -->
      <div class="reg__row">
        <div class="reg__field">
          <input type="text" name="name" placeholder="Anarana" required
                 value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="text" name="firstname" placeholder="Fanampiny" required
                 value="<?= htmlspecialchars($old['firstname'] ?? '') ?>">
        </div>
      </div>

      <!-- Ligne 2 : Email + Mot de passe -->
      <div class="reg__row">
        <div class="reg__field">
          <input type="email" name="email" placeholder="Email" required
                 value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="password" name="password" placeholder="Teny miafina (min. 6)" required>
        </div>
      </div>

      <!-- Ligne 3 : Type + Localisation -->
      <div class="reg__row">
        <div class="reg__field">
          <select name="account_type" required>
            <option value="">Karazana kaonty</option>
            <option value="farmer"   <?= ($old['account_type'] ?? '') === 'farmer'   ? 'selected' : '' ?>>Mpamboly</option>
            <option value="client"   <?= ($old['account_type'] ?? '') === 'client'   ? 'selected' : '' ?>>Client</option>
            <option value="supplier" <?= ($old['account_type'] ?? '') === 'supplier' ? 'selected' : '' ?>>Mpamokatra</option>
            <option value="admin"    <?= ($old['account_type'] ?? '') === 'admin'    ? 'selected' : '' ?>>Administrateur</option>
          </select>
        </div>
        <div class="reg__field">
          <input type="text" name="localisation" placeholder="Toerana"
                 value="<?= htmlspecialchars($old['localisation'] ?? '') ?>">
        </div>
      </div>

      <!-- Champs farmer (cachés par défaut) -->
      <div id="farmer-fields" class="reg__row reg__conditional">
        <div class="reg__field">
          <input type="number" name="land_area" placeholder="Velarany (ha)"
                 value="<?= htmlspecialchars($old['land_area'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="number" name="year_of_experience" placeholder="Taona traikefa"
                 value="<?= htmlspecialchars($old['year_of_experience'] ?? '') ?>">
        </div>
      </div>

      <!-- Champs client (cachés par défaut) -->
      <div id="client-fields" class="reg__row reg__conditional">
        <div class="reg__field">
          <input type="text" name="client_type" placeholder="Karazana client"
                 value="<?= htmlspecialchars($old['client_type'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="text" name="preference" placeholder="Safidy"
                 value="<?= htmlspecialchars($old['preference'] ?? '') ?>">
        </div>
      </div>

      <!-- Téléphone -->
      <div class="reg__row reg__row--phone">
        <div id="phones-container" class="reg__phones">
          <div class="reg__field">
            <input type="tel" name="phones[]" placeholder="Laharana telefaona" required>
          </div>
        </div>
        <button type="button" class="reg__add-phone" onclick="addPhone()">+</button>
      </div>

      <button class="reg__btn" type="submit">Hamorona kaonty</button>

    </form>

    <p class="reg__login">
      Efa manana kaonty? <a href="/login">Hiditra</a>
    </p>

  </div>
</section>

<script>
document.querySelector('[name="account_type"]').addEventListener('change', function () {
    const isFarmer = this.value === 'farmer';
    const isClient = this.value === 'client';
    document.getElementById('farmer-fields').style.display = isFarmer ? 'flex' : 'none';
    document.getElementById('client-fields').style.display = isClient ? 'flex' : 'none';
});
document.querySelector('[name="account_type"]').dispatchEvent(new Event('change'));

function addPhone() {
    const div = document.createElement('div');
    div.className = 'reg__field';
    const input = document.createElement('input');
    input.type = 'tel';
    input.name = 'phones[]';
    input.placeholder = 'Laharana telefaona';
    div.appendChild(input);
    document.getElementById('phones-container').appendChild(div);
}
</script>