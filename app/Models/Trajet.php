<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;
     protected $fillable = [
        'eleve_id',
        'duree_minutes',
        'moyen_transport',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}
