<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $fillable = ['nom','etat', 'tailleDispo','couleur_id',];

    public function campagnes()
    {
        return $this->belongsToMany('App\Models\Campagne');
    }

    public function couleur()
    {
        return $this->belongsTo('App\Models\Couleur');
    }
}
