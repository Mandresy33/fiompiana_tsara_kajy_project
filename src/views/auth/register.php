<section class="login">
  <div class="login__card">

    <h1 class="login__title">e-ompy</h1>

    <?php if ($error): ?>
      <div class="login__error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="login__form" method="POST" action="/register">
        <div class="login__field">
      <input class="" type="text" name="name" placeholder="Anarana" required
             value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        </div>

      <div class="login__field">
        <input type="text" name="firstname" placeholder="Fanampiny" required
               value="<?= htmlspecialchars($old['firstname'] ?? '') ?>">
      </div>

      <div class="login__field">
        <input type="email" name="email" placeholder="Email" required
               value="<?= htmlspecialchars($old['email'] ?? '') ?>">
      </div>

      <div class="login__field">
        <input type="password" name="password" placeholder="Teny miafina (6 caractères min)" required>
      </div>

      <div class="login__field">
        <select name="account_type" required>
            <option value="">Karazana kaonty</option>
            <option value="farmer" <?= ($old['account_type'] ?? '') === 'farmer' ? 'selected' : '' ?>>Mpamboly</option>
            <option value="client" <?= ($old['account_type'] ?? '') === 'client' ? 'selected' : '' ?>>Client</option>
            <option value="supplier" <?= ($old['account_type'] ?? '') === 'supplier' ? 'selected' : '' ?>>Mpamokatra</option>
            <option value="admin" <?= ($old['account_type'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrateur</option>
        </select>
      </div>

      <div class="login__field">
        <input type="text" name="localisation" placeholder="Toerana"
               value="<?= htmlspecialchars($old['localisation'] ?? '') ?>">
      </div>

      <!-- Champs farmer -->
      <div id="farmer-fields">
        <input type="number" name="land_area" placeholder="Velarany (ha)"
               value="<?= htmlspecialchars($old['land_area'] ?? '') ?>">
        <input type="number" name="year_of_experience" placeholder="Taona traikefa"
               value="<?= htmlspecialchars($old['year_of_experience'] ?? '') ?>">
      </div>

      <!-- Champs client -->
      <div id="client-fields">
        <div class="login__field">
          <input type="text" name="client_type" placeholder="Karazana client"
                 value="<?= htmlspecialchars($old['client_type'] ?? '') ?>">
        </div>
        <div class="login__field">
          <input type="text" name="preference" placeholder="Safidy"
                 value="<?= htmlspecialchars($old['preference'] ?? '') ?>">
        </div>
      </div>

      <!-- Téléphones dynamiques -->
      <div id="phones-container">
        <input type="tel" name="phones[]" placeholder="Laharana telefaona" required>
      </div>

      <button type="button" onclick="addPhone()">+ Laharan-telefaona hafa</button>

      <button class="login__btn" type="submit">Hamorona kaonty</button>

    </form>

    <p class="login__register">
      Efa manana kaonty? <a href="/login">Hiditra</a>
    </p>

  </div>
</section>

<script>
// Afficher/masquer les champs selon le type de compte
document.querySelector('[name="account_type"]').addEventListener('change', function () {
    const isFarmer = this.value === 'farmer';
    const isClient = this.value === 'client';
    document.getElementById('farmer-fields').style.display = isFarmer ? 'block' : 'none';
    document.getElementById('client-fields').style.display = isClient ? 'block' : 'none';
});
// État initial
document.querySelector('[name="account_type"]').dispatchEvent(new Event('change'));

// Ajouter un champ téléphone
function addPhone() {
    const input = document.createElement('input');
    input.type = 'tel';
    input.name = 'phones[]';
    input.placeholder = 'Laharana telefaona';
    document.getElementById('phones-container').appendChild(input);
}
</script>