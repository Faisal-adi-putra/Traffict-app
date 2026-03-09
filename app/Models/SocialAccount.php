<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAccount extends Model
{
    protected $fillable = ['name', 'platform', 'username'];

    public function stats()
    {
        return $this->hasMany(SocialStat::class);
    }
}
