<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCom extends Model
{
    use HasFactory;
    protected $fillable = ['grandeur', 'quantite', 'produit_id', 'couleur_id', 'campagne_id', 'user_id'];

}