<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <div class="row mt-4 d-flex justify-content-center">
        <div class="col-6">
            <h3 class="text-success"><?= $data['title']; ?></h3>
        </div>
    </div>

    <div class="row mt-3 d-<?= $data['display']; ?> justify-content-center">
        <div class="col-6 text-begin text-<?= $data['color']; ?>">
            <div class="alert alert-<?= $data['color']; ?>" role="alert">
                <?= $data['message']; ?>
            </div>
        </div>
    </div>

    <div class="row mt-3 d-flex justify-content-center">
        <div class="col-6">
            <form action="<?= URLROOT; ?>/ZangeresController/update/<?= $data['zangeres']->Id; ?>" method="post">
                <input type="hidden" name="id" value="<?= $_POST['id'] ?? $data['zangeres']->Id; ?>">

                <div class="mb-3">
                    <label for="voornaam" class="form-label">Voornaam</label>
                    <input name="voornaam" type="text" class="form-control <?php if (isset($data['errors']['voornaam'])): ?>is-invalid<?php endif; ?>" id="voornaam" value="<?= $_POST['voornaam'] ?? $data['zangeres']->Voornaam; ?>">
                    <?php if (isset($data['errors']['voornaam'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['voornaam']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="achternaam" class="form-label">Achternaam</label>
                    <input name="achternaam" type="text" class="form-control <?php if (isset($data['errors']['achternaam'])): ?>is-invalid<?php endif; ?>" id="achternaam" value="<?= $_POST['achternaam'] ?? $data['zangeres']->Achternaam; ?>">
                    <?php if (isset($data['errors']['achternaam'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['achternaam']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="genre" class="form-label">Genre</label>
                    <input name="genre" type="text" class="form-control <?php if (isset($data['errors']['genre'])): ?>is-invalid<?php endif; ?>" id="genre" value="<?= $_POST['genre'] ?? $data['zangeres']->Genre; ?>">
                    <?php if (isset($data['errors']['genre'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['genre']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="land" class="form-label">Land</label>
                    <input name="land" type="text" class="form-control <?php if (isset($data['errors']['land'])): ?>is-invalid<?php endif; ?>" id="land" value="<?= $_POST['land'] ?? $data['zangeres']->Land; ?>">
                    <?php if (isset($data['errors']['land'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['land']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="grammyawards" class="form-label">Grammy Awards</label>
                    <input name="grammyawards" type="number" class="form-control <?php if (isset($data['errors']['grammyawards'])): ?>is-invalid<?php endif; ?>" id="grammyawards" value="<?= $_POST['grammyawards'] ?? $data['zangeres']->Grammyawards; ?>">
                    <?php if (isset($data['errors']['grammyawards'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['grammyawards']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="vermogen" class="form-label">Vermogen (in euro's)</label>
                    <input name="vermogen" type="number" step="0.01" class="form-control <?php if (isset($data['errors']['vermogen'])): ?>is-invalid<?php endif; ?>" id="vermogen" value="<?= $_POST['vermogen'] ?? $data['zangeres']->Vermogen; ?>">
                    <?php if (isset($data['errors']['vermogen'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['vermogen']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="geboortedatum" class="form-label">Geboortedatum</label>
                    <input name="geboortedatum" type="date" class="form-control <?php if (isset($data['errors']['geboortedatum'])): ?>is-invalid<?php endif; ?>" id="geboortedatum" value="<?= $_POST['geboortedatum'] ?? $data['zangeres']->Geboortedatum; ?>">
                    <?php if (isset($data['errors']['geboortedatum'])): ?>
                        <div class="invalid-feedback"><?= $data['errors']['geboortedatum']; ?></div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Verstuur</button>
            </form>
            <br>
            <a href="<?= URLROOT; ?>/ZangeresController/index"><i class="bi bi-arrow-left"></i> Terug</a>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/includes/footer.php'; ?>
