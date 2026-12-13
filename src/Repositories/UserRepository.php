<?php

namespace App\Repositories;

use App\Database\Database;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM users
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT *
            FROM users
            WHERE email = :email
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'email' => $email
        ]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    public function create(string $firstname, string $lastname, string $email, string $passwordHash): int
    {
        $sql = "
            INSERT INTO users
            (firstname, lastname, email, password)
            VALUES
            (:firstname, :lastname, :email, :password)
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $passwordHash
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
