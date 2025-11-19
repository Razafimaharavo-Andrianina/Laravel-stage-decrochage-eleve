<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;
    protected $fillable = [
        'eleve_id',
        'score',
        'niveau_risque',
        'model_version',
        'computed_at'
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

}
