<?php

namespace app\models;

use Flight;
use PDO;

class UserModel
{

    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function emailExists($email)
    {
        $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
        $st->execute([(string)$email]);
        return (bool)$st->fetchColumn();
    }

    public function findByEmail($email)
    {
        $st = $this->pdo->prepare("SELECT id, nom, prenom, email, telephone FROM users WHERE email=? LIMIT 1");
        $st->execute([(string)$email]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function create(string $nom, string $prenom, string $email, string $hash, string $telephone)
    {
        $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone)
      VALUES(?,?,?,?,?)
    ");
        $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
        return $this->pdo->lastInsertId();
    }

    public function login($email, $passw)
    {
        $st = $this->pdo->prepare("SELECT password_hash FROM users WHERE email=? LIMIT 1");
        $st->execute([(string)$email]);
        $passwordHash = $st->fetchColumn();

        return is_string($passwordHash) && password_verify((string)$passw, $passwordHash);
    }
}
