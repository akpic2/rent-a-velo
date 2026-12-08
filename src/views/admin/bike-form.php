<?php // $bike n'existe que quand on modifie un vélo ?>
<h2 class="title"><?= isset($bike) ? 'Modifier un vélo' : 'Enregistrer un vélo' ?></h2>

<?php if (isset($erreur)): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<!-- enctype obligatoire pour envoyer un fichier -->
<form class="form" action="?url=<?= isset($bike) ? 'velo-update' : 'velo-store' ?>" method="post" enctype="multipart/form-data">
    <?php if (isset($bike)): ?>
        <input type="hidden" name="bike_id" value="<?= $bike->getBikeId() ?>">
        <img class="table__img" src="<?= htmlspecialchars($bike->getPhotoUrl()) ?>" alt="Photo actuelle du vélo">
    <?php endif; ?>

    <div class="form__field">
        <label for="registration_number">Immatriculation</label>
        <input type="text" name="registration_number" id="registration_number" placeholder="VEL-006" value="<?= isset($bike) ? htmlspecialchars($bike->getRegistrationNumber()) : '' ?>" required>
    </div>

    <div class="form__field">
        <label for="photo">Photo (JPG, PNG ou WEBP)</label>
        <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div class="form__check">
        <input type="checkbox" name="availability" id="availability" <?= !isset($bike) || $bike->getAvailability() === 1 ? 'checked' : '' ?>>
        <label for="availability">En service (réservable)</label>
    </div>

    <button class="button" type="submit">Enregistrer</button>
</form>

<a href="?url=admin-velos">← Retour aux vélos</a>
