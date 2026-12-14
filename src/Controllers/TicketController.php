<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Ticket;
use App\Exceptions\AccessDeniedException;
use InvalidArgumentException;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {}

    public function index(): array
    {
        return [
            'success' => true,
            'data' => $this->ticketService->getAllTickets()
        ];
    }

    public function show(int $id): array
    {
        try {
            return [
                'success' => true,
                'data' => $this->ticketService->getTicket($id)
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function create(array $data): array
    {
        $title = trim($this->text($data, 'title'));
        $description = trim($this->text($data, 'description'));
        $priority = $this->text($data, 'priority');

        $errors = $this->ticketService->validate($title, $description, $priority);

        if ($errors !== []) {
            return [
                'success' => false,
                'error' => 'Le formulaire contient des erreurs.',
                'errors' => $errors
            ];
        }

        try {
            $author = $this->ticketService->findAuthor((int) ($data['user_id'] ?? 0));

            $ticket = new Ticket(
                null,
                $title,
                $description,
                $priority,
                'ouvert',
                $author
            );

            return [
                'success' => true,
                'data' => $this->ticketService->createTicket($ticket)
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'errors' => []
            ];
        }
    }

    public function changeStatus(int $id, string $status): array
    {
        try {
            $this->ticketService->changeStatus($id, $status);

            return [
                'success' => true,
                'data' => $this->ticketService->getTicket($id)
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function list(array $user): array
    {
        return [
            'success' => true,
            'data' => $this->ticketService->getTicketsForUser($user)
        ];
    }

    public function showForUser(int $id, array $user): array
    {
        try {
            return [
                'success' => true,
                'data' => $this->ticketService->getTicketForUser($id, $user)
            ];
        } catch (AccessDeniedException $e) {
            return ['success' => false, 'code' => 403, 'error' => $e->getMessage()];
        } catch (InvalidArgumentException $e) {
            return ['success' => false, 'code' => 404, 'error' => $e->getMessage()];
        }
    }

    public function changeStatusForUser(int $id, array $data, array $user): array
    {
        try {
            $this->ticketService->changeStatusForUser($id, $this->text($data, 'status'), $user);

            return [
                'success' => true,
                'data' => $this->ticketService->getTicket($id)
            ];
        } catch (AccessDeniedException $e) {
            return ['success' => false, 'code' => 403, 'error' => $e->getMessage()];
        } catch (InvalidArgumentException $e) {
            return ['success' => false, 'code' => 400, 'error' => $e->getMessage()];
        }
    }

    private function text(array $data, string $key): string
    {
        $value = $data[$key] ?? '';

        return is_string($value) ? $value : '';
    }
}
