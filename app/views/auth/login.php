<?php

/** @var array<string,string> $values */
/** @var array<string,string> $errors */
/** @var bool $success */
/** @var string $csrfToken */
/** @var string $baseUrl */
$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', 'password' => '', '_global' => ''];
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= $escape($baseUrl) ?>bootstrap/css/bootstrap.min.css">
    <title>Connexion</title>
</head>


<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Connexion utilisateur</h4>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($errors['_global'])): ?>
                            <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success">Connexion réussie ✅</div>
                        <?php endif; ?>

                        <form id="loginForm" method="post" action="<?= $escape($baseUrl) ?>login" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <div id="formStatus" class="alert d-none"></div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" class="form-control <?= $invalidClass($errors, 'email') ?>" value="<?= $escape($values['email'] ?? '') ?>">
                                <div class="invalid-feedback" id="emailError"><?= $escape($errors['email'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input id="password" name="password" type="password" class="form-control <?= $invalidClass($errors, 'password') ?>">
                                <div class="invalid-feedback" id="passwordError"><?= $escape($errors['password'] ?? '') ?></div>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
                        </form>

                        <script src="<?= $escape($baseUrl) ?>js/validation-ajax.js" defer></script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>