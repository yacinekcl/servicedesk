<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    // JSON pour la cloche : nombre de non lues + 10 dernières
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'items' => $user->notifications()->latest()->limit(10)->get()
                ->map(fn (DatabaseNotification $n) => $this->present($n))
                ->values(),
        ]);
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    // Clic sur une notification : marquer comme lue puis ouvrir le ticket
    public function open(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $ticket = $notification->data['ticket'] ?? null;

        return $ticket
            ? redirect()->route('tickets.show', $ticket)
            : redirect()->route('dashboard');
    }

    private function present(DatabaseNotification $n): array
    {
        $d = $n->data;
        $ticket = $d['ticket'] ?? '';
        $actor = $d['actor'] ?? '';

        $text = match ($d['event'] ?? '') {
            'created' => "Nouveau ticket {$ticket} (".($d['category'] ?? '—').' · '.($d['type'] ?? '—').") de {$actor}",
            'taken' => "Votre ticket {$ticket} a été pris en charge par {$actor}",
            'closed' => "Votre ticket {$ticket} a été clôturé par {$actor}",
            'cancelled' => "Votre ticket {$ticket} a été annulé par {$actor}",
            default => "Mise à jour du ticket {$ticket}",
        };

        return [
            'id' => $n->id,
            'text' => $text,
            'time' => $n->created_at->locale('fr')->diffForHumans(),
            'read' => $n->read_at !== null,
            'url' => route('notifications.open', $n->id),
        ];
    }
}