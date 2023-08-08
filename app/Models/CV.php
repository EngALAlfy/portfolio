<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CV extends Model
{
    use HasFactory;


    function getCreatedAtAttribute($date){
        return Carbon::createFromTimeString($date)->format('Y-m-d');
    }
    protected $fillable = [
        'id',
        'about',
        'job_title',
        'name',
        'slug',
        'user_name',
        'photo',
        'email',
        'address',
        'phone',
        'website',
        'rtl',
        'is_marraied',
        'have_car',
        'have_driving_licence',
        'twitter',
        'facebook',
        'linkedin',
        'github',
        'stackoverflow',
        'whatsapp',
        'user_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function skills()
    {
        return $this->hasMany(Skill::class);
    }
    public function languages()
    {
        return $this->hasMany(Language::class);
    }
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
    public function works()
    {
        return $this->hasMany(Work::class);
    }
}
