<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('pages')->truncate();
        Schema::enableForeignKeyConstraints();
        Page::create(['title' => 'سياية الخصوصية' , "slug" => "privacy"]);
        Page::create(['title' => 'من نحن'  , "slug" => "about"]);
        Page::create(['title' => 'معلومات التواصل'  , "slug" => "contact"]);
    }
}
