<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactModele extends Model
{
    protected $table = 'contacts';
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone'
    ];

    use HasFactory;
}
