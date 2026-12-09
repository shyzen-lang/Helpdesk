<?php

namespace App\Entities;

use InvalidArgumentException;   

abstract class User
{
    private int $id;
    private string $lastName;
    private string $firstName;
    private string $email;

    public function __construct(int $id, string $lastName, string $firstName, string $email)
    {
        $this->id = $id;
        $this->lastName = $lastName;
        $this->firstName = $firstName;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getLastName(): string
    {
        return $this->lastName;
    }
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }
    public function getDisplayName(): string
    {
        return $this->getName() . " (" . $this->getRole() . ")";
    }

    abstract public function getRole(): string;

    public function display(): void
    {
        echo "Utilisateur n°" . $this->id . PHP_EOL;
        echo "Nom : " . $this->lastName . PHP_EOL;
        echo "Prénom : " . $this->firstName . PHP_EOL;
        echo "E-mail : " . $this->email . PHP_EOL;
        echo "Rôle : " . $this->getRole() . PHP_EOL;
    }

    public function changeEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                'Adresse e-mail invalide.'
            );
        }

        $this->email = $email;
    }
}
