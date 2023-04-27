<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campagne extends Model
{
    use HasFactory;

    public function produits()
    {
        return $this->belongsToMany('App\Models\Produit');
    }

    protected $fillable = ['nom','nbmax', 'datePublication', 'dateSondage', 'dateFin', 'etat'];

}
