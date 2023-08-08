<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title',
        'slug',
        'desc',
        'content',
        'photo',
        'c_v_id',
        'user_id',
    ];


    function getCreatedAtAttribute($date){
        return Carbon::createFromTimeString($date)->format('Y-m-d');
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
