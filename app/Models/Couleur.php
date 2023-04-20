<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Couleur extends Model
{
    use HasFactory;
    protected $fillable = ['nom_couleur', 'hex'];

    public function itemscommandes()
    {
        return $this->HasMany('App\Model\Itemscommande');
    }
}
