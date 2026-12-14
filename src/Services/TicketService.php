<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Entities\Ticket;
use App\Entities\User;
use App\Entities\Client;
use App\Exceptions\AccessDeniedException;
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

        if ($this->length($ticket->getTitle()) > 180) {
            throw new InvalidArgumentException(
                'Le titre ne doit pas depasser 180 caracteres.'
            );
        }

        if ($this->length(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description est trop courte.'
            );
        }

        if ($this->length($ticket->getDescription()) > 5000) {
            throw new InvalidArgumentException(
                'La description ne doit pas depasser 5000 caracteres.'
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

    public function validate(string $title, string $description, string $priority): array
    {
        $errors = [];

        if (trim($title) === '') {
            $errors['title'] = 'Le titre est obligatoire.';
        } elseif ($this->length($title) > 180) {
            $errors['title'] = 'Le titre ne doit pas depasser 180 caracteres.';
        }

        if ($this->length(trim($description)) < 10) {
            $errors['description'] = 'La description doit contenir au moins 10 caracteres.';
        } elseif ($this->length($description) > 5000) {
            $errors['description'] = 'La description ne doit pas depasser 5000 caracteres.';
        }

        if (!in_array($priority, self::PRIORITIES, true)) {
            $errors['priority'] = 'Priorite invalide.';
        }

        return $errors;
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

    public function getTicketsForUser(array $user): array
    {
        if ($this->isStaff($user)) {
            return $this->repository->findAll();
        }

        return $this->repository->findByUserId($user['id']);
    }

    public function getTicketForUser(int $id, array $user): array
    {
        $ticket = $this->getTicket($id);

        if (!$this->isStaff($user) && (int) $ticket['user_id'] !== $user['id']) {
            throw new AccessDeniedException(
                'Vous n\'avez pas acces a ce ticket.'
            );
        }

        return $ticket;
    }

    public function changeStatusForUser(int $id, string $status, array $user): void
    {
        if (!$this->isStaff($user)) {
            throw new AccessDeniedException(
                'Seul un technicien peut modifier le statut.'
            );
        }

        $this->getTicketForUser($id, $user);
        $this->changeStatus($id, $status);
    }

    public function isStaff(array $user): bool
    {
        return in_array($user['role'], ['technician', 'admin'], true);
    }

    private function length(string $text): int
    {
        return preg_match_all('/./us', $text);
    }
}
