<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\TicketNotifier;

class TicketProcessingController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user()->load('role', 'categories');

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $categoryId = $request->query('category');

        // Catégories que l'utilisateur peut traiter (toutes pour l'admin)
        $allowedCategories = $user->isAdmin()
            ? Category::orderBy('name')->get(['id', 'name'])
            : $user->categories->sortBy('name')->values();

        $tickets = Ticket::with(['category', 'incidentType', 'user'])
            ->whereIn('category_id', $allowedCategories->pluck('id'))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('sona', 'like', "%{$search}%");
                        });
                });
            })
            // En attente d'abord, puis en cours, puis le reste ; le plus récent en premier
            ->orderByRaw("CASE status WHEN 'en_attente' THEN 0 WHEN 'en_cours' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('tickets.processing', [
            'tickets' => $tickets,
            'categories' => $allowedCategories,
            'search' => $search,
            'status' => $status,
            'categoryId' => $categoryId,
        ]);
    }

    // En attente -> En cours de traitement
public function take(Request $request, Ticket $ticket, TicketNotifier $notifier)
{
    $this->authorizeTicket($request, $ticket);

    if ($ticket->status !== Ticket::STATUS_PENDING) {
        return back()->withErrors(['action' => 'Seul un ticket en attente peut être pris en charge.']);
    }

    $ticket->update([
        'status' => Ticket::STATUS_IN_PROGRESS,
        'assigned_to' => $request->user()->id,
        'taken_at' => now(),
    ]);

    $notifier->taken($ticket, $request->user());

    return back()->with('success', "Le ticket {$ticket->ticket_number} est pris en charge.");
}

// En cours de traitement -> Clôturé
public function close(Request $request, Ticket $ticket, TicketNotifier $notifier)
{
    $this->authorizeTicket($request, $ticket);

    if ($ticket->status !== Ticket::STATUS_IN_PROGRESS) {
        return back()->withErrors(['action' => 'Seul un ticket en cours de traitement peut être clôturé.']);
    }

    $ticket->update([
        'status' => Ticket::STATUS_CLOSED,
        'closed_at' => now(),
        'closed_by' => $request->user()->id,
    ]);

    $notifier->closed($ticket, $request->user());

    return back()->with('success', "Le ticket {$ticket->ticket_number} est clôturé.");
}

// En attente ou En cours -> Annulé
public function cancel(Request $request, Ticket $ticket, TicketNotifier $notifier)
{
    $this->authorizeTicket($request, $ticket);

    if (! in_array($ticket->status, [Ticket::STATUS_PENDING, Ticket::STATUS_IN_PROGRESS])) {
        return back()->withErrors(['action' => 'Ce ticket ne peut plus être annulé.']);
    }

    $ticket->update(['status' => Ticket::STATUS_CANCELLED]);

    $notifier->cancelled($ticket, $request->user());

    return back()->with('success', "Le ticket {$ticket->ticket_number} est annulé.");
}

    // L'ingénieur ne gère que ses catégories ; l'admin gère tout
    private function authorizeTicket(Request $request, Ticket $ticket): void
    {
        /** @var User $user */
        $user = $request->user()->load('role', 'categories');

        abort_unless($user->managesCategory($ticket->category_id), 403);
    }
}
