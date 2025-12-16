<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pointage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeFactory> */
    use HasFactory;

    public function pointages(): HasMany
    {
        return $this->hasMany(Pointage::class);
    }
}
