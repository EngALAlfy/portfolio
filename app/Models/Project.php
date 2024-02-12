<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasImageTrait;

    protected $fillable = [
        "name",
        "slug",
        "image",
        "order",
        "description",
        "is_private",
        "github_url",
        "demo_url",
    ];

    protected $casts = [
        "is_private" => "boolean",
    ];


    protected $appends = [
        'imageName',
        'imageUrl',
        'imageHtml',
    ];
}
