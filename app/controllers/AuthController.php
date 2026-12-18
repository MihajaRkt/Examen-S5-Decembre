<?php

namespace app\controllers;

use app\services\UserService;
use app\services\Validator;
use app\models\UserModel;

use Flight;
use RuntimeException;
use Throwable;

class AuthController
{

    public function showLogin()
    {
        Flight::render('auth/login', [
            'values' => ['email' => '', 'password' => ''],
            'errors' => ['email' => '', 'password' => ''],
            'success' => false
        ]);
    }
    public static function showRegister()
    {
        Flight::render('auth/register', [
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
            'success' => false
        ]);
    }

    public static function validateRegisterAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $pdo  = Flight::db();
            $repo = new UserModel($pdo);

            $req = Flight::request();

            $input = [
                'nom' => $req->data->nom,
                'prenom' => $req->data->prenom,
                'email' => $req->data->email,
                'password' => $req->data->password,
                'confirm_password' => $req->data->confirm_password,
                'telephone' => $req->data->telephone,
            ];

            $res = Validator::validateRegister($input, $repo);

            Flight::json([
                'ok' => $res['ok'],
                'errors' => $res['errors'],
                'values' => $res['values'],
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            Flight::json([
                'ok' => false,
                'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
                'values' => []
            ]);
        }
    }

    public static function validateLoginAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $req = Flight::request();
            $input = [
                'email' => $req->data->email ?? '',
                'password' => $req->data->password ?? '',
            ];
            $res = Validator::validateLogin($input);

            Flight::json([
                'ok' => $res['ok'],
                'errors' => $res['errors'],
                'values' => $res['values'],
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            Flight::json([
                'ok' => false,
                'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
                'values' => []
            ]);
        }
    }

    public function postRegister()
    {
        $pdo  = Flight::db();
        $repo = new UserModel($pdo);
        $svc  = new UserService($pdo);

        $req = Flight::request();

        $input = [
            'nom' => $req->data->nom,
            'prenom' => $req->data->prenom,
            'email' => $req->data->email,
            'password' => $req->data->password,
            'confirm_password' => $req->data->confirm_password,
            'telephone' => $req->data->telephone,
        ];

        $res = Validator::validateRegister($input, $repo);

        if ($res['ok']) {
            $svc->register($res['values'], (string)$input['password']);

            $this->startSession($res['values']['email']);
            Flight::redirect('/entretiens');

            // Flight::render('auth/register', [
            //     'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
            //     'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
            //     'success' => true
            // ]);
            return;
        }

        Flight::render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function postLogin()
    {
        $req = Flight::request();
        $input = [
            'email' => $req->data->email ?? '',
            'password' => $req->data->password ?? '',
        ];
        $res = Validator::validateLogin($input);

        if (!$res['ok']) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => $res['errors'] + ['_global' => ''],
                'success' => false
            ]);
            return;
        }

        $svc = new UserService(Flight::db());
        if (!$svc->login($res['values']['email'], (string)$input['password'])) {
            Flight::render('auth/login', [
                'values' => $res['values'],
                'errors' => [
                    'email' => '',
                    'password' => '',
                    '_global' => 'Email ou mot de passe incorrect'
                ],
                'success' => false
            ]);
            return;
        }

        $this->startSession($res['values']['email']);
        Flight::redirect('/entretiens');
    }

    public function startSession($email)
    {
        $user = new UserModel(Flight::db());
        $u = $user->findByEmail($email);

        if (!is_array($u)) {
            throw new RuntimeException('Utilisateur introuvable lors de la création de la session.');
        }

        $this->ensureSessionStarted();
        if (!session_regenerate_id(true)) {
            throw new RuntimeException("Impossible de renouveler l'identifiant de session.");
        }

        $_SESSION['user'] = $u;
    }

    public function logout()
    {
        $this->ensureSessionStarted();
        unset($_SESSION['user']);
        Flight::redirect('/');
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
            throw new RuntimeException('Impossible de démarrer la session.');
        }
    }
}
