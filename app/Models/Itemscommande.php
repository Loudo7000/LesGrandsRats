<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itemscommande extends Model
{
    use HasFactory;

    protected $fillable = ['grandeur', 'quantite', 'produit_id', 'couleur_id', 'campagne_id', 'user_id'];

    public function produit()
    {
        return $this->belongTo('App\Models\Produit');
    }
    
    public function couleur()
    {
        return $this->belongTo('App\Models\Couleur');
    }


}
