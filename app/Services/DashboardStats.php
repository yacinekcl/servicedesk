<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardStats
{
    public const PERIODS = [
        'week' => 'Cette semaine',
        'month' => 'Ce mois',
        'year' => 'Cette année',
        'all' => 'Tout le temps',
    ];

    private const TOP_TECHNICIANS = 5;

    public static function startOf(string $period): ?Carbon
    {
        return match ($period) {
            'week' => now()->startOfWeek(Carbon::SUNDAY),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            default => null,
        };
    }

    public function build(string $period): array
    {
        $start = self::startOf($period);

        // Tickets créés pendant la période
        $created = fn () => Ticket::query()
            ->when($start, fn ($q) => $q->where('created_at', '>=', $start));

        // Par statut
        $statuses = array_fill_keys(array_keys(Ticket::STATUS_LABELS), 0);
        $byStatus = $created()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        foreach ($byStatus as $status => $count) {
            $statuses[$status] = (int) $count;
        }
        $total = array_sum($statuses);

        // Par catégorie et par type d'incident
        $categoryCounts = $created()->selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')->pluck('total', 'category_id');
        $typeCounts = $created()->selectRaw('incident_type_id, COUNT(*) as total')
            ->groupBy('incident_type_id')->pluck('total', 'incident_type_id');

        $categories = Category::with('incidentTypes')->get()
            ->map(function (Category $c) use ($categoryCounts, $typeCounts) {
                $types = $c->incidentTypes
                    ->map(fn ($t) => [
                        'name' => $t->name,
                        'count' => (int) ($typeCounts[$t->id] ?? 0),
                        'active' => (bool) $t->is_active,
                    ])
                    ->sortBy([['count', 'desc'], ['name', 'asc']])
                    ->values()
                    ->all();

                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'active' => (bool) $c->is_active,
                    'count' => (int) ($categoryCounts[$c->id] ?? 0),
                    'types' => $types,
                ];
            })
            ->sortBy([['count', 'desc'], ['name', 'asc']])
            ->values()
            ->all();

        return [
            'period' => $period,
            'start' => $start,
            'total' => $total,
            'statuses' => $statuses,
            'categories' => $categories,
            'ranking' => $this->topTechnicians($start),
        ];
    }

    // Classement : tickets clôturés pendant la période, par la personne qui les a clôturés
    private function topTechnicians(?Carbon $start): array
    {
        $closed = Ticket::query()
            ->where('status', Ticket::STATUS_CLOSED)
            ->whereNotNull('closed_by')
            ->when($start, fn ($q) => $q->where('closed_at', '>=', $start))
            ->get(['closed_by', 'created_at', 'taken_at', 'closed_at']);

        if ($closed->isEmpty()) {
            return [];
        }

        $users = User::whereIn('id', $closed->pluck('closed_by')->unique())->get()->keyBy('id');

        return $closed->groupBy('closed_by')
            ->map(function ($tickets, $userId) use ($users) {
                // Temps de traitement : pris en charge -> clôturé
                $handling = $tickets->filter(fn ($t) => $t->taken_at && $t->closed_at)
                    ->map(fn ($t) => max(0, $t->closed_at->getTimestamp() - $t->taken_at->getTimestamp()));

                // Délai de prise en charge : créé -> pris en charge
                $response = $tickets->filter(fn ($t) => $t->taken_at)
                    ->map(fn ($t) => max(0, $t->taken_at->getTimestamp() - $t->created_at->getTimestamp()));

                $avgHandling = $handling->avg();

                return [
                    'name' => $users->get($userId)?->name ?? 'Utilisateur inconnu',
                    'closed' => $tickets->count(),
                    'handling' => self::formatDuration($avgHandling),
                    'response' => self::formatDuration($response->avg()),
                    'sort' => $avgHandling ?? PHP_INT_MAX,
                ];
            })
            ->sortBy([['closed', 'desc'], ['sort', 'asc']])
            ->take(self::TOP_TECHNICIANS)
            ->values()
            ->all();
    }

    private static function formatDuration(int|float|null $seconds): string
    {
        if ($seconds === null) {
            return '—';
        }

        $s = (int) round($seconds);
        if ($s < 60) {
            return '< 1 min';
        }

        $m = intdiv($s, 60);
        if ($m < 60) {
            return $m.' min';
        }

        $h = intdiv($m, 60);
        $m %= 60;
        if ($h < 24) {
            return $m > 0 ? $h.' h '.str_pad((string) $m, 2, '0', STR_PAD_LEFT) : $h.' h';
        }

        $d = intdiv($h, 24);
        $h %= 24;

        return $h > 0 ? $d.' j '.$h.' h' : $d.' j';
    }
}