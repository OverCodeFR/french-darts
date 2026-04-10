<?php

namespace App\Models\Organization;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class League extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'website',
        'slug',
        'logo'
    ];

    public function committees() : HasMany
    {
        return $this->hasMany(Committee::class);
    }

    public function clubs() : HasManyThrough
    {
        return $this->hasManyThrough(Club::class, Committee::class);
    }
}
