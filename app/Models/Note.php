<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;
     protected $fillable = [
        'eleve_id',
        'trimestre1',
        'trimestre2',
        'trimestre3',
        'redouble',
        'annee',
    ];
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}
