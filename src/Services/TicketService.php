<?php

namespace App\Services;

require_once __DIR__ . '/../Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../Entities/Ticket.php';
require_once __DIR__ . '/../Entities/User.php';

use App\Repositories\TicketRepositoryInterface;
use App\Entities\Ticket;
use App\Entities\User;
use InvalidArgumentException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(string $title, string $description, User $creator, string $priority = 'normale'): Ticket
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException(
                'Le titre du ticket est obligatoire.'
            );
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException(
                'La description du ticket est obligatoire.'
            );
        }

        $ticket = new Ticket(
            $this->generateId(),
            $title,
            $description,
            $priority,
            'ouvert',
            $creator
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new InvalidArgumentException(
                'Le ticket #' . $id . ' est introuvable.'
            );
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new InvalidArgumentException(
                'Le ticket #' . $id . ' est deja ferme.'
            );
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new InvalidArgumentException(
                'Impossible de supprimer : le ticket #' . $id . ' est introuvable.'
            );
        }
    }

    private function generateId(): int
    {
        $maxId = 0;

        foreach ($this->repository->findAll() as $ticket) {
            if ($ticket->getId() > $maxId) {
                $maxId = $ticket->getId();
            }
        }

        return $maxId + 1;
    }
}