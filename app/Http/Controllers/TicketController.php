<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\TicketNotifier;

class TicketController extends Controller
{
    // Mes demandes
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $categoryId = $request->query('category');

        $tickets = $request->user()->tickets()
            ->with(['category', 'incidentType'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'like', "%{$search}%")
                        ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('incidentType', fn($t) => $t->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', [
            'tickets' => $tickets,
            'categories' => Category::orderBy('name')->get(['id', 'name']), // filtre : toutes, même inactives
            'formCategories' => Category::active()
                ->with(['incidentTypes' => fn($q) => $q->active()->orderBy('name')->select('id', 'category_id', 'name')])
                ->orderBy('name')
                ->get(['id', 'name']), // « Nouveau ticket » : actives seulement
            'nextNumber' => Ticket::generateNumber(),
            'search' => $search,
            'status' => $status,
            'categoryId' => $categoryId,
        ]);
    }

    // Création depuis la boîte de dialogue
    public function store(Request $request, TicketNotifier $notifier)
    {
        $data = $request->validate([
            'office_number' => ['required', 'string', 'max:20'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'incident_type_id' => [
                'required',
                Rule::exists('incident_types', 'id')
                    ->where('category_id', $request->category_id)
                    ->where('is_active', true),
            ],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $ticket = DB::transaction(fn() => $request->user()->tickets()->create([
            ...$data,
            'ticket_number' => Ticket::generateNumber(),
            'status' => Ticket::STATUS_PENDING,
        ]));

        $notifier->created($ticket);

        return redirect()
            ->route('tickets.index')
            ->with('success', "Le ticket {$ticket->ticket_number} a été enregistré.");
    }

    // Annulation par le demandeur (uniquement tant que le ticket est en attente)
    public function cancel(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        if ($ticket->status !== Ticket::STATUS_PENDING) {
            return back()->withErrors(['cancel' => 'Seul un ticket en attente peut être annulé.']);
        }

        $ticket->update(['status' => Ticket::STATUS_CANCELLED]);

        return redirect()
            ->route('tickets.index')
            ->with('success', "Le ticket {$ticket->ticket_number} a été annulé.");
    }

    // Détail : le propriétaire, ou un ingénieur de la catégorie, ou l'admin
    public function show(Request $request, Ticket $ticket)
    {
        $user = $request->user()->load('role', 'categories');

        $isOwner = $ticket->user_id === $user->id;
        $canManage = $user->managesCategory($ticket->category_id);

        abort_unless($isOwner || $canManage, 403);

        $ticket->load(['category', 'incidentType', 'user', 'assignee']);

        return view('tickets.show', compact('ticket', 'isOwner', 'canManage'));
    }
}
