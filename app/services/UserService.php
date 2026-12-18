<?php

declare(strict_types=1);

namespace app\services;

use app\models\UserModel;
use PDO;

final class UserService
{
    private PDO $db;
    private UserModel $userModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->userModel = new UserModel($db);
    }

    /**
     * @param array<string,mixed> $input
     * @return array{ok:bool,errors:array<string,string>,values:array<string,string>}
     */
    public function validateRegistration(array $input): array
    {
        /** @var array<string,string> $errors */
        $errors = array_fill_keys(['nom', 'prenom', 'email', 'password', 'confirm_password', 'telephone'], '');
        $values = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'prenom' => trim((string) ($input['prenom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'telephone' => preg_replace('/\s+/u', '', trim((string) ($input['telephone'] ?? ''))) ?? '',
        ];
        $password = (string) ($input['password'] ?? '');
        $confirmation = (string) ($input['confirm_password'] ?? '');

        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        if (mb_strlen($values['prenom']) < 2) {
            $errors['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
        }
        if ($values['email'] === '') {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = "L'email n'est pas valide.";
        } elseif ($this->userModel->emailExists($values['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($password !== $confirmation) {
            $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
        }
        if (!preg_match('/^[0-9]{8,15}$/', $values['telephone'])) {
            $errors['telephone'] = 'Le téléphone doit contenir entre 8 et 15 chiffres.';
        }

        return ['ok' => !array_filter($errors), 'errors' => $errors, 'values' => $values];
    }

    /** @param array<string,string> $values */
    public function register(array $values, string $plainPassword): int
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        return (int) $this->userModel->create(
            $values['nom'],
            $values['prenom'],
            $values['email'],
            $hash,
            $values['telephone']
        );
    }

    public function login(string $email, string $password): bool
    {
        return $this->userModel->login($email, $password);
    }
}
