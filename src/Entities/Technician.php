<?php

namespace App\Entities;

use InvalidArgumentException; 

require_once __DIR__ . '/User.php';

class Technician extends User
{
    private string $speciality;

    public function __construct(int $id, string $lastName, string $firstName, string $email, string $speciality)
    {
        parent::__construct($id, $lastName, $firstName, $email);
        $this->changeSpeciality($speciality);
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return "Technicien";
    }

    public function changeSpeciality(string $speciality): void
    {
        $allowedSpecialities = [
            'Réseau',
            'Système',
            'Support utilisateur',
            'Matériel informatique'
        ];

        if (!in_array($speciality, $allowedSpecialities, true)) {
            throw new InvalidArgumentException(
                'Specialite invalide.'
            );
        }

        $this->speciality = $speciality;
    }
}
