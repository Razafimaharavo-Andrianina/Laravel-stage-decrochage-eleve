<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    use HasFactory;

      protected $fillable = [
        'eleve_id',
        'periode',
        'total_absences',
        'total_retards',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }
}
