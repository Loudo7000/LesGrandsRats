<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $fillable = ['nom_produit', 'taille_dispo'];

    public function paniers() : HasMany
    {
        return $this->hasMany('App\Model\Panier');
    }
}
