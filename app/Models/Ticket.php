<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    public const STATUS_PENDING = 'en_attente';
    public const STATUS_IN_PROGRESS = 'en_cours';
    public const STATUS_CLOSED = 'cloture';
    public const STATUS_CANCELLED = 'annule';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'En attente',
        self::STATUS_IN_PROGRESS => 'En cours de traitement',
        self::STATUS_CLOSED => 'Clôturé',
        self::STATUS_CANCELLED => 'Annulé',
    ];

    protected $fillable = [
        'ticket_number', 'user_id', 'assigned_to', 'office_number',
        'category_id', 'incident_type_id', 'message', 'status',
        'taken_at', 'closed_at', 'closed_by',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Prochain numéro : T + aaaa + MM + jj + ordre (2 chiffres minimum).
     * Le compteur repart à 01 chaque jour, sans limite journalière.
     */
    public static function generateNumber(): string
    {
        $prefix = 'T'.now()->format('Ymd');

        // Tri par longueur puis par valeur : ...99 < ...100
        $last = static::where('ticket_number', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(ticket_number) DESC')
            ->orderByDesc('ticket_number')
            ->value('ticket_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 2, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getRouteKeyName(): string
    {
        return 'ticket_number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function closer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function incidentType(): BelongsTo
    {
        return $this->belongsTo(IncidentType::class);
    }
}