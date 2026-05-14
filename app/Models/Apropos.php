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
        'user_id',
    ];

    /* Les attributs qui doivent être convertis en types natifs */
    protected $casts = [ 'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'etat' => 'string',
        'user_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',

    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
