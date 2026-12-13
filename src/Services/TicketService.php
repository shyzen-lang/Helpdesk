<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Entities\Ticket;
use App\Entities\User;
use App\Entities\Client;
use InvalidArgumentException;

class TicketService
{
    private const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const STATUSES = ['ouvert', 'en_cours', 'en_attente', 'ferme'];

    public function __construct(
        private TicketRepository $repository,
        private UserRepository $userRepository
    ) {}

    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException(
                'Le titre est obligatoire.'
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description est trop courte.'
            );
        }

        if (!in_array($ticket->getPriority(), self::PRIORITIES, true)) {
            throw new InvalidArgumentException(
                'Priorite invalide.'
            );
        }

        if ($this->userRepository->findById($ticket->getUserId()) === null) {
            throw new InvalidArgumentException(
                'L\'auteur du ticket n\'existe pas.'
            );
        }

        $ticket->changeStatus('ouvert');

        return $this->repository->create($ticket);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function getTicket(int $id): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new InvalidArgumentException(
                'Le ticket #' . $id . ' est introuvable.'
            );
        }

        return $ticket;
    }

    public function changeStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException(
                'Statut invalide.'
            );
        }

        $ticket = $this->getTicket($id);

        if ($status === 'ferme' && $ticket['status'] === 'closed') {
            throw new InvalidArgumentException(
                'Le ticket #' . $id . ' est deja ferme.'
            );
        }

        $this->repository->updateStatus($id, $status);
    }

    public function findAuthor(int $userId): User
    {
        $user = $this->userRepository->findById($userId);

        if ($user === null) {
            throw new InvalidArgumentException(
                'L\'auteur du ticket n\'existe pas.'
            );
        }

        return new Client(
            (int) $user['id'],
            $user['lastname'],
            $user['firstname'],
            $user['email']
        );
    }
}