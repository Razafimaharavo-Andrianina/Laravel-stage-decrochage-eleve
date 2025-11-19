<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sante extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'eleve_id',
        'condition',
        'remarques',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}
