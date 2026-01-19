<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    protected $guarded = ['id'];

    // Relasi: Milik Class
    public function animalClass() {
        return $this->belongsTo(AnimalClass::class);
    }
}
