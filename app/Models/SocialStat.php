<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialStat extends Model
{
    protected $fillable = [
        'social_account_id',
        'date',
        'followers',
        'likes',
        'comments',
        'shares',
        'reach',
        'impressions'
    ];

    public function socialAccount()
{
    return $this->belongsTo(SocialAccount::class);
}
public function getYesterdayData()
{
    return self::where('social_account_id', $this->social_account_id)
        ->where('date', '<', $this->date)
        ->orderBy('date', 'desc')
        ->first();
}

public function getGrowthAttribute()
{
    $yesterday = $this->getYesterdayData();

    if (!$yesterday) {
        return 0;
    }

    return $this->followers - $yesterday->followers;
}

public function getGrowthPercentageAttribute()
{
    $yesterday = $this->getYesterdayData();

    if (!$yesterday || $yesterday->followers == 0) {
        return 0;
    }

    return round(
        (($this->followers - $yesterday->followers) / $yesterday->followers) * 100,
        2
    );
}
}
