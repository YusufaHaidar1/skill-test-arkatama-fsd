<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pets extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'pet_code',
        'name',
        'type',
        'age',
        'weight',
    ];

    protected $casts = [
        'age' => 'integer',
        'weight' => 'float',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function checkups()
    {
        return $this->hasMany(Checkup::class, 'pet_id');
    }
}
