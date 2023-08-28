<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('skills')->truncate();
        Schema::enableForeignKeyConstraints();
        $skills = [
            [
                "name" => "Laravel/PHP",
                "percent" => 90,
            ],[
                "name" => "Laravel Websockets",
                "percent" => 80,
            ],[
                "name" => "Livewire",
                "percent" => 80,
            ],[
                "name" => "Flutter",
                "percent" => 85,
            ],[
                "name" => "Flutter Provider",
                "percent" => 85,
            ],[
                "name" => "HTML/CSS",
                "percent" => 80,
            ],[
                "name" => "JavaScript",
                "percent" => 75,
            ],[
                "name" => "JSON",
                "percent" => 85,
            ],[
                "name" => "RESTful API",
                "percent" => 90,
            ],[
                "name" => "Graphql API",
                "percent" => 70,
            ],[
                "name" => "Git",
                "percent" => 80,
            ],[
                "name" => "NodeJs Express",
                "percent" => 70,
            ],[
                "name" => "NodeJs Socket IO",
                "percent" => 70,
            ],[
                "name" => "MYSQL/MongoDB",
                "percent" => 80,
            ],[
                "name" => "Linux Servers/SSH",
                "percent" => 70,
            ],[
                "name" => "Trello",
                "percent" => 60,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
