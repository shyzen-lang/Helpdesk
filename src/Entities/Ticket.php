<?php
namespace App\Entities;

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Technician.php';
require_once __DIR__ . '/Comment.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(int $id, string $title, string $description, string $priority, string $status, User $creator)
    {
        $this->id = $id;
        $this->description = $description;
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
        $this->creator = $creator;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getPriority(): string
    {
        return $this->priority;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
        $comment->attachToTicket($this->id);
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function display(): void
    {
        echo "Ticket n°" . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "Etat : " . $this->status . PHP_EOL;
        echo "Créé par : " . $this->creator->getFirstName() . " " . $this->creator->getLastName() . PHP_EOL;
        if ($this->assignedTechnician === null) {
            echo "Technicien : aucun" . PHP_EOL;
        } else {
            echo "Technicien : " . $this->assignedTechnician->getFirstName() . " " . $this->assignedTechnician->getLastName() . PHP_EOL;
        }
        echo "Commentaires :" . PHP_EOL;
        foreach ($this->comments as $comment) {
            echo "- " . $comment->getAuthor()->getFirstName() . " : " . $comment->getContent() . PHP_EOL;
        }
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement ' . $this->status . '.';
    }


    public function changeTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException(
                'Le titre ne peut pas etre vide.'
            );
        }

        $this->title = $title;
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException(
                'Priorite invalide.'
            );
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        $allowedStatuses = [
            'ouvert',
            'en_cours',
            'ferme'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'Etat invalide.'
            );
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }
}
