<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRea extends Model
{
    use HasFactory;

    protected $table = 'servicereas';

    /* Les attributs qui sont assignables en masse */
    protected $fillable = [
        'nom',
        'description',
        'photo1',
        'photo2',
        'type',
        'date',
        'technologie',
        'niveau',
        'etat',
        'created_by',
        'updated_by'
    ];

    /* Les attributs qui doivent être convertis en types natifs */
    protected $casts = [ 'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'date' => 'date',
        'etat' => 'string',
    ];

    //belongsTo (Many to One)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
