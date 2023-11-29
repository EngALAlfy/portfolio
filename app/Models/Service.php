<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    use HasImageTrait;

    protected $fillable = [
        "name",
        "image",
        "description",
    ];

    protected $appends = [
        'imageName',
        'imageUrl',
        'imageHtml',
    ];
}
