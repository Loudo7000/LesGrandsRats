<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itemscommande extends Model
{
    use HasFactory;

    protected $fillable = ['produit','quantite','taille','couleur','user_id','campagne_id', ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}
