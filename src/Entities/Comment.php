<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private int $id;
    private string $content;
    private User $author;
    private ?int $ticketId = null;

    public function __construct(int $id, string $content, User $author)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException(
                'Le commentaire ne peut pas etre vide.'
            );
        }

        $this->id = $id;
        $this->content = $content;
        $this->author = $author;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function getAuthor(): User
    {
        return $this->author;
    }

     public function getTicketId(): ?int
    {
        return $this->ticketId;
    }

     public function attachToTicket(int $ticketId): void
    {
        $this->ticketId = $ticketId;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute au ticket #' . $this->ticketId . '.';
    }
}
