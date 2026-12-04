<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Entrée ou sortie de stock d'un produit, avec le membre du personnel qui l'a faite
 * (null pour un mouvement ancien dont l'auteur n'est pas connu).
 */
class MouvementStock extends Model
{
    public const TYPE_ENTREE = 'entree';

    public const TYPE_SORTIE = 'sortie';

    protected $fillable = [
        'id_p',
        'type',
        'quantite',
        'motif',
        'id_ut',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_p');
    }

    public function auteur()
    {
        return $this->belongsTo(Staff::class, 'id_ut', 'id_staff');
    }

    public function estEntree(): bool
    {
        return $this->type === self::TYPE_ENTREE;
    }
}
