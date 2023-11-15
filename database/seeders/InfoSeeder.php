<?php

namespace Database\Seeders;

use App\Models\Info;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InfoSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('infos')->truncate();
        Schema::enableForeignKeyConstraints();
        $data = [
            [
                'key' => 'contact_message',
                'value' => "I'm excited to hear from you. Whether you have a project in mind, want to collaborate, or just want to say hi, feel free to reach out. I'm always open to new opportunities and conversations. Let's make something great together!",
            ],
            [
                'key' => 'linkedin',
                'value' => 'https://www.linkedin.com/in/islam-hassan-alalfy-2b2234167',
            ],
            [
                'key' => 'github',
                'value' => 'https://github.com/EngALAlfy',
            ],
            [
                'key' => 'discord',
                'value' => '_alalfy',
            ],
            [
                'key' => 'about',
                'value' => 'Experienced PHP, Laravel, Flutter, Node.js, Python, JS, and front-end developer. Passionate about solving complex problems, building applications, and staying updated with the latest tech.',
            ],
            [
                'key' => 'address',
                'value' => 'Cairo Egypt',
            ],
            [
                'key' => 'phone',
                'value' => '01098559403',
            ],
            [
                'key' => 'email',
                'value' => 'alalfy@mail.com',
            ],
            [
                'key' => 'name',
                'value' => 'Islam Hassan Alalfy',
            ],
            [
                'key' => 'job',
                'value' => 'Developer',
            ],
            [
                'key' => 'birthday',
                'value' => '01-01-1998',
            ],
            [
                'key' => 'about_details',
                'value' => "I'm Islam Hassan Alalfy, a 25-year-old developer specializing in Android and iOS app development using Flutter. With a background in engineering, I've evolved into a versatile professional with expertise in full-stack technologies, including PHP, Laravel, Symfony, Node.js, and more. As a freelancer, I've tackled diverse projects that refined my skills and adaptability. My collaborative approach complements my ability to craft captivating user interfaces using HTML, CSS, and JavaScript. Looking forward, I'm committed to driving innovative software solutions that resonate with users and make a meaningful impact.",
            ],
            [
                'key' => 'clients_count',
                'value' => '15',
            ],
            [
                'key' => 'years_of_experience',
                'value' => '4',
            ],
            [
                'key' => 'projects_count',
                'value' => '46',
            ],
            [
                'key' => 'cv',
                'value' => 'https://pdfhost.io/v/BxFeOal76_developer',
            ],
            [
                'key' => 'site_name',
                'value' => 'ALALFY Portfolio',
            ],[
                'key' => 'copyright',
                'value' => '&copy; Copyright <strong>ALAlfy</strong>. All Rights Reserved 2023',
            ],
            [
                'key' => 'site_logo',
                'value' => '',
            ],
            [
                'key' => 'location',
                'value' => 'Cairo , Egypt',
            ],[
                'key' => 'languages',
                'value' => 'Arabic , English',
            ],[
                'key' => 'education',
                'value' => 'Faculty of engineering Al Azhar university',
            ],[
                'key' => 'facebook',
                'value' => 'https://www.facebook.com/EngineerMix',
            ],[
                'key' => 'paypal',
                'value' => 'https://paypal.me/islamalalfy?country.x=EG&locale.x=ar_EG',
            ],
        ];

        foreach ($data as $info) {
            Info::create($info);
        }
    }
}
