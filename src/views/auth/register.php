<section class="reg">
  <div class="reg__card">

    <h1 class="reg__title">e-ompy</h1>
    <div class="reg__title-line"></div>
    <p class="reg__subtitle">Créez votre compte pour rejoindre la plateforme</p>

    <?php if ($error): ?>
      <div class="reg__error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="reg__form" method="POST" action="/register">

      <!-- Ligne 1 : Nom + Prénom -->
      <div class="reg__row">
        <div class="reg__field">
          <input type="text" name="name" placeholder="Nom" required
                 value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="text" name="firstname" placeholder="Prénom" required
                 value="<?= htmlspecialchars($old['firstname'] ?? '') ?>">
        </div>
      </div>

      <!-- Ligne 2 : Email + Mot de passe -->
      <div class="reg__row">
        <div class="reg__field">
          <input type="email" name="email" placeholder="Adresse e-mail" required
                 value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="password" name="password" placeholder="Mot de passe (min. 6 caractères)" required minlength="6">
        </div>
      </div>

      <!-- Ligne 3 : Type + Localisation -->
      <div class="reg__row">
        <div class="reg__field">
          <select name="account_type" id="account_type" required>
            <option value="">Type de compte</option>
            <option value="farmer"   <?= ($old['account_type'] ?? '') === 'farmer'   ? 'selected' : '' ?>>Éleveur</option>
            <option value="client"   <?= ($old['account_type'] ?? '') === 'client'   ? 'selected' : '' ?>>Client</option>
            <option value="supplier" <?= ($old['account_type'] ?? '') === 'supplier' ? 'selected' : '' ?>>Fournisseur</option>
          </select>
        </div>
        <div class="reg__field">
          <input type="text" name="localisation" placeholder="Localisation"
                 value="<?= htmlspecialchars($old['localisation'] ?? '') ?>">
        </div>
      </div>

      <!-- Champs éleveur (cachés par défaut) -->
      <div id="farmer-fields" class="reg__row reg__conditional">
        <div class="reg__field">
          <input type="number" step="0.01" name="land_area" placeholder="Superficie (ha)"
                 value="<?= htmlspecialchars($old['land_area'] ?? '') ?>">
        </div>
        <div class="reg__field">
          <input type="number" name="year_of_experience" placeholder="Années d'expérience"
                 value="<?= htmlspecialchars($old['year_of_experience'] ?? '') ?>">
        </div>
      </div>

      <!-- Champs client (cachés par défaut) -->
      <div id="client-fields" class="reg__row reg__conditional">
        <div class="reg__field">
          <select name="client_type">
            <option value="">Type de client</option>
            <option value="particulier" <?= ($old['client_type'] ?? '') === 'particulier' ? 'selected' : '' ?>>Particulier</option>
            <option value="restaurant"  <?= ($old['client_type'] ?? '') === 'restaurant'  ? 'selected' : '' ?>>Restaurant</option>
            <option value="revendeur"   <?= ($old['client_type'] ?? '') === 'revendeur'   ? 'selected' : '' ?>>Revendeur</option>
            <option value="entreprise"  <?= ($old['client_type'] ?? '') === 'entreprise'  ? 'selected' : '' ?>>Entreprise</option>
          </select>
        </div>
        <div class="reg__field">
          <input type="text" name="preference" placeholder="Préférence (ex : volaille, bovins...)"
                 value="<?= htmlspecialchars($old['preference'] ?? '') ?>">
        </div>
      </div>

      <!-- Téléphone -->
      <div class="reg__row reg__row--phone">
        <div id="phones-container" class="reg__phones">
          <div class="reg__field">
            <input type="tel" name="phones[]" placeholder="Numéro de téléphone" required>
          </div>
        </div>
        <button type="button" class="reg__add-phone" onclick="addPhone()" title="Ajouter un numéro">+</button>
      </div>

      <button class="reg__btn" type="submit">Créer mon compte</button>

    </form>

    <p class="reg__login">
      Vous avez déjà un compte ? <a href="/login">Se connecter</a>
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
    input.placeholder = 'Numéro de téléphone';
    div.appendChild(input);
    document.getElementById('phones-container').appendChild(div);
}
</script>
