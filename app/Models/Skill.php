<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasImageTrait;

    protected $fillable = [
        "name",
        "image",
        "percent",
    ];

    protected $appends = [
        'imageName',
        'imageUrl',
        'imageHtml',
    ];

}
