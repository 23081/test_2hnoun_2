<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Livre extends Model
{
    use HasFactory;

    /**
     * Un livre appartient à un auteur.
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class);
    }
}
