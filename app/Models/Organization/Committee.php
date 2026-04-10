<?php

namespace App\Models\Organization;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'website',
        'slug',
        'logo',
        'league_id'
    ];

    public function league() : BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function clubs() : HasMany
    {
        return $this->hasMany(Club::class);
    }


}
