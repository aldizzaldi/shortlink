<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shortlink extends Model
{
    protected $primaryKey = 'code';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'code', 'destination_url',
        'utm_source', 'utm_medium', 'utm_campaign', 'clicks',
        // 'utm_content', 'utm_term',
    ];
}
