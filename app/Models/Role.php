<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'description', 'scope', 'is_admin', 'handles_tickets'];

    protected function casts(): array
    {
        return [
            'is_admin' => 'boolean',
            'handles_tickets' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}