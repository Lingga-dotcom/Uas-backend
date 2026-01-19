<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalClass extends Model
{
    protected $guarded = ['id'];

    // Relasi: Milik Subfilum
    public function subfilum() {
        return $this->belongsTo(Subfilum::class);
    }

    // Relasi: 1 Class punya banyak Species
    public function species() {
        return $this->hasMany(Species::class);
    }
}