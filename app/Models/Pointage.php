<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    //

     public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
