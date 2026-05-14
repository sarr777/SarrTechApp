<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apropos extends Model
{
    use HasFactory;

    /* Les attributs qui sont assignables en masse */
    protected $fillable = [
        'photo1',
        'photo2',
        'description1',
        'description2',
        'etat',
    ];

    /* Les attributs qui doivent être convertis en types natifs */
    protected $casts = [ 'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'etat' => 'string',
    ];

    //belongsTo (Many to One)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
