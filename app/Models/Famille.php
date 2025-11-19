<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Famille extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'eleve_id',
        'situation_financiere',
        'profession_parents',
        'nombre_enfants'
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}
