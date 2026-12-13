<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use PDO;

class TicketRepository
{
    private PDO $pdo;

    // Correspondance entre les valeurs PHP et les valeurs MySQL
    private const PRIORITIES = [
        'basse' => 'low',
        'normale' => 'normal',
        'haute' => 'high',
        'critique' => 'urgent'
    ];

    private const STATUSES = [
        'ouvert' => 'open',
        'en_cours' => 'in_progress',
        'en_attente' => 'waiting',
        'ferme' => 'closed'
    ];

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
    {
        $sql = "
            SELECT *
            FROM tickets
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'user_id' => $userId
        ]);

        return $statement->fetchAll();
    }

    public function create(Ticket $ticket): int
    {
        $sql = "
            INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => self::PRIORITIES[$ticket->getPriority()],
            'status' => self::STATUSES[$ticket->getStatus()],
            'user_id' => $ticket->getUserId()
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $ticket->setId($id);

        return $id;
    }

    public function update(Ticket $ticket): bool
    {
        $sql = "
            UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute([
            'id' => $ticket->getId(),
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => self::PRIORITIES[$ticket->getPriority()],
            'status' => self::STATUSES[$ticket->getStatus()]
        ]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $sql = "
            UPDATE tickets
            SET status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute([
            'id' => $id,
            'status' => self::STATUSES[$status]
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        return $statement->rowCount() > 0;
    }
}
