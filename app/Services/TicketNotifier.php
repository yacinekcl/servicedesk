<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivity;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class TicketNotifier
{
    // Nouveau ticket : ingénieurs actifs de la catégorie, sinon les administrateurs
    public function created(Ticket $ticket): void
    {
        $ticket->loadMissing(['user', 'category', 'incidentType']);

        $recipients = $this->engineersOf($ticket->category_id, $ticket->user_id);

        if ($recipients->isEmpty()) {
            $recipients = $this->admins($ticket->user_id);
        }

        $this->send($recipients, [
            'event' => 'created',
            'ticket' => $ticket->ticket_number,
            'actor' => $ticket->user->name,
            'category' => $ticket->category->name,
            'type' => $ticket->incidentType->name,
        ]);
    }

    public function taken(Ticket $ticket, User $actor): void
    {
        $this->toRequester($ticket, $actor, 'taken');
    }

    public function closed(Ticket $ticket, User $actor): void
    {
        $this->toRequester($ticket, $actor, 'closed');
    }

    public function cancelled(Ticket $ticket, User $actor): void
    {
        $this->toRequester($ticket, $actor, 'cancelled');
    }

    private function toRequester(Ticket $ticket, User $actor, string $event): void
    {
        $ticket->loadMissing('user');
        $requester = $ticket->user;

        if (! $requester || ! $requester->is_active || $requester->id === $actor->id) {
            return;
        }

        $this->send(collect([$requester]), [
            'event' => $event,
            'ticket' => $ticket->ticket_number,
            'actor' => $actor->name,
        ]);
    }

    private function engineersOf(int $categoryId, int $exceptUserId): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->where('id', '!=', $exceptUserId)
            ->whereHas('role', fn ($q) => $q->where('handles_tickets', true))
            ->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId))
            ->get();
    }

    private function admins(int $exceptUserId): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->where('id', '!=', $exceptUserId)
            ->whereHas('role', fn ($q) => $q->where('is_admin', true))
            ->get();
    }

    private function send(Collection $recipients, array $payload): void
    {
        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new TicketActivity($payload));
    }
}