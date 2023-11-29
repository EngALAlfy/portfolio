<?php

namespace App\Models;

use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;

class Info extends Model implements Viewable
{
    use InteractsWithViews;

    protected $table = "infos";
    protected $fillable = [
        'key',
        'value',
    ];

    protected $casts = [
        "key" => "string"
    ];
}
