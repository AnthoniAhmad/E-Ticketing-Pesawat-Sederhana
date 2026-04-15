<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airline extends Model
{
    protected $fillable = ['name', 'code', 'logo_path'];

    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class);
    }
}

