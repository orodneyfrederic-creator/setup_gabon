<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    use HasFactory;

    protected $table = 'devis';

    protected $fillable = [
        'reference',
        'numero',
        'client_nom',
        'client_email',
        'client_tel',
        'client_entreprise',
        'statut',
        'notes',
        'date_validite',
        'montant_total',
    ];

    public function lignes()
    {
        return $this->hasMany(LigneDevis::class, 'id_devis');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'id_devis');
    }
}
