<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Ticket;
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
        try {
            $author = $this->ticketService->findAuthor((int) ($data['user_id'] ?? 0));

            $ticket = new Ticket(
                null,
                trim($data['title'] ?? ''),
                trim($data['description'] ?? ''),
                $data['priority'] ?? 'normale',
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
                'error' => $e->getMessage()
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
}