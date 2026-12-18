<?php

/** @var array<string,string> $values */
/** @var array<string,string> $errors */
/** @var bool $success */
/** @var string $csrfToken */
/** @var string $baseUrl */
$values = $values ?? ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
$errors = $errors ?? ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => '', '_global' => ''];
$success = $success ?? false;
$csrfToken = $csrfToken ?? '';
$baseUrl = $baseUrl ?? (defined('BASE_URL') ? BASE_URL . '/' : '/');
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$invalidClass = static function (array $fieldErrors, string $field): string {
    return ($fieldErrors[$field] ?? '') !== '' ? 'is-invalid' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="<?= $escape($baseUrl) ?>bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Inscription utilisateur</h4>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success">Inscription réussie ✅</div>
                        <?php endif; ?>

                        <form id="registerForm" method="post" action="<?= $escape($baseUrl) ?>register" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <div id="formStatus" class="alert d-none"></div>

                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input id="nom" name="nom" class="form-control <?= $invalidClass($errors, 'nom') ?>" value="<?= $escape($values['nom'] ?? '') ?>">
                                <div class="invalid-feedback" id="nomError"><?= $escape($errors['nom'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input id="prenom" name="prenom" class="form-control <?= $invalidClass($errors, 'prenom') ?>" value="<?= $escape($values['prenom'] ?? '') ?>">
                                <div class="invalid-feedback" id="prenomError"><?= $escape($errors['prenom'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>">
                                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>">
                                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmation</label>
                                <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= $invalidClass($errors, 'confirm_password') ?>">
                                <div class="invalid-feedback" id="confirmPasswordError"><?= $escape($errors['confirm_password'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input id="telephone" name="telephone" class="form-control <?= $invalidClass($errors, 'telephone') ?>" value="<?= $escape($values['telephone'] ?? '') ?>">
                                <div class="invalid-feedback" id="telephoneError"><?= $escape($errors['telephone'] ?? '') ?></div>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
                        </form>

                        <script src="<?= $escape($baseUrl) ?>js/validation-ajax.js" defer></script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>