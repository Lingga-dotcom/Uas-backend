<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subfilum extends Model
{
    protected $guarded = ['id'];

    // Relasi: 1 Subfilum punya banyak Class
    public function animalClasses() {
        return $this->hasMany(AnimalClass::class);
    }
}
