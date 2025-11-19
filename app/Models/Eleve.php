<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;
    protected $table = 'eleves';

    protected $fillable = [
        'nom',
        'prenom',
        'etablissement',
        'classe',
        'date_naissance',
        'adresse',
        'email',
        'user_id',
        'matricule'
    ];
    //ajouter la relation pour (un user un eleves )
    public function user()
   {
       return $this->belongsTo(User::class);
   }


    // Relations
    public function note()
    {
        return $this->hasMany(Note::class, 'eleve_id');
    }

    public function absence()
    {
        return $this->hasMany(Absence::class, 'eleve_id');
    }

    public function famille()
    {
        return $this->hasOne(Famille::class, 'eleve_id');
    }

    public function trajet()
    {
        return $this->hasOne(Trajet::class, 'eleve_id');
    }

    public function sante()
    {
        return $this->hasOne(Sante::class, 'eleve_id');
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'eleve_id');
    }
}
