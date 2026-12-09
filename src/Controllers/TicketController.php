<?php

namespace App\Controllers;

require_once __DIR__ . '/../Services/TicketService.php';

use App\Services\TicketService;
use App\Entities\User;
use InvalidArgumentException;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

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

    public function create(string $title, string $description, User $creator): array
    {
        try {
            return [
                'success' => true,
                'data' => $this->ticketService->createTicket($title, $description, $creator)
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function close(int $id): array
    {
        try {
            return [
                'success' => true,
                'data' => $this->ticketService->closeTicket($id)
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}