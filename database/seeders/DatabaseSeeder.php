<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Session;
use App\Models\Speaker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──
        User::firstOrCreate(
            ['email' => 'admin@afdb2026.org'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('AfDB2026!'),
                'is_admin' => true,
            ]
        );

        // ── Sessions ──
        $sessions = [
            // May 25
            ['day'=>'may25','time_start'=>'09:00','time_end'=>'10:30','type'=>'keynote','title'=>'Opening Ceremony & Presidential Address','speaker'=>'Dr. Akinwumi Adesina','room'=>'Main Plenary Hall','responses'=>384],
            ['day'=>'may25','time_start'=>'11:00','time_end'=>'12:30','type'=>'panel',  'title'=>"Africa's Energy Transition: Pathways to Net Zero",'speaker'=>'Nadia Khoury','room'=>'Hall A','responses'=>312],
            ['day'=>'may25','time_start'=>'14:00','time_end'=>'15:30','type'=>'workshop','title'=>'Climate Finance Instruments Workshop','speaker'=>'Emmanuel Mwamba','room'=>'Room 204','responses'=>222],
            ['day'=>'may25','time_start'=>'16:00','time_end'=>'17:00','type'=>'breakout','title'=>'Digital Infrastructure for Financial Inclusion','speaker'=>'Fatima Al-Hassan','room'=>'Room 108','responses'=>178],
            // May 26
            ['day'=>'may26','time_start'=>'09:00','time_end'=>'10:30','type'=>'keynote','title'=>'Food Systems Transformation in Africa','speaker'=>'Dr. Akinwumi Adesina','room'=>'Main Plenary Hall','responses'=>341],
            ['day'=>'may26','time_start'=>'11:00','time_end'=>'12:30','type'=>'panel',  'title'=>'Youth Employment & Entrepreneurship Forum','speaker'=>'Multiple Speakers','room'=>'Hall B','responses'=>289],
            ['day'=>'may26','time_start'=>'14:00','time_end'=>'15:30','type'=>'workshop','title'=>'Trade Finance & AfCFTA Implementation','speaker'=>'Nadia Khoury','room'=>'Room 201','responses'=>195],
            ['day'=>'may26','time_start'=>'16:00','time_end'=>'17:30','type'=>'breakout','title'=>'Private Sector Investment in Agriculture','speaker'=>'Fatima Al-Hassan','room'=>'Room 112','responses'=>167],
            // May 27
            ['day'=>'may27','time_start'=>'09:30','time_end'=>'11:00','type'=>'keynote','title'=>'Infrastructure Financing: Closing the Gap','speaker'=>'Emmanuel Mwamba','room'=>'Main Plenary Hall','responses'=>328],
            ['day'=>'may27','time_start'=>'11:30','time_end'=>'13:00','type'=>'panel',  'title'=>'Governance, Accountability & Development','speaker'=>'Panel of Ministers','room'=>'Hall A','responses'=>256],
            ['day'=>'may27','time_start'=>'14:00','time_end'=>'15:30','type'=>'workshop','title'=>'Gender Mainstreaming in Development Finance','speaker'=>'Fatima Al-Hassan','room'=>'Room 205','responses'=>212],
            // May 28
            ['day'=>'may28','time_start'=>'09:00','time_end'=>'10:30','type'=>'keynote','title'=>'Technology & Innovation for Development','speaker'=>'Dr. Akinwumi Adesina','room'=>'Main Plenary Hall','responses'=>295],
            ['day'=>'may28','time_start'=>'11:00','time_end'=>'12:30','type'=>'panel',  'title'=>'Climate Adaptation: Stories from the Field','speaker'=>'Emmanuel Mwamba','room'=>'Hall C','responses'=>243],
            // May 29
            ['day'=>'may29','time_start'=>'09:00','time_end'=>'10:30','type'=>'keynote','title'=>'Closing Ceremony & Abidjan Declaration','speaker'=>'All Leadership','room'=>'Main Plenary Hall','responses'=>418],
            ['day'=>'may29','time_start'=>'11:00','time_end'=>'12:00','type'=>'panel',  'title'=>'2027 Annual Meeting Preview','speaker'=>'Secretariat','room'=>'Hall A','responses'=>189],
        ];

        foreach ($sessions as $s) {
            Session::firstOrCreate(['title' => $s['title'], 'day' => $s['day']], $s);
        }

        // ── Speakers ──
        $speakers = [
            ['name'=>'Dr. Akinwumi Adesina','title'=>'President, African Development Bank Group','country'=>"Côte d'Ivoire",'country_flag'=>'🇨🇮','avatar_bg'=>'rgba(200,168,75,0.1)', 'sort_order'=>1],
            ['name'=>'Nadia Khoury',         'title'=>'VP, Private Sector & Infrastructure Finance','country'=>'Morocco',      'country_flag'=>'🇲🇦','avatar_bg'=>'rgba(0,180,160,0.1)',  'sort_order'=>2],
            ['name'=>'Emmanuel Mwamba',      'title'=>'Director, Climate Change & Green Growth',    'country'=>'Zambia',       'country_flag'=>'🇿🇲','avatar_bg'=>'rgba(90,100,200,0.1)', 'sort_order'=>3],
            ['name'=>'Fatima Al-Hassan',     'title'=>'Chief Economist, AfDB',                      'country'=>'Nigeria',      'country_flag'=>'🇳🇬','avatar_bg'=>'rgba(212,83,126,0.1)','sort_order'=>4],
            ['name'=>'Moussa Konaté',        'title'=>'Minister of Finance, Mali',                  'country'=>'Mali',         'country_flag'=>'🇲🇱','avatar_bg'=>'rgba(0,180,160,0.1)',  'sort_order'=>5],
            ['name'=>'Amara Williams',       'title'=>'CEO, Pan-African Energy Alliance',           'country'=>'Ghana',        'country_flag'=>'🇬🇭','avatar_bg'=>'rgba(90,100,200,0.1)', 'sort_order'=>6],
            ['name'=>'Zainab Ndlovu',        'title'=>'Head, Gender & Social Development',          'country'=>'South Africa', 'country_flag'=>'🇿🇦','avatar_bg'=>'rgba(212,83,126,0.1)','sort_order'=>7],
            ['name'=>'Tewodros Regassa',     'title'=>'Climate Finance Advisor',                    'country'=>'Ethiopia',     'country_flag'=>'🇪🇹','avatar_bg'=>'rgba(200,168,75,0.1)', 'sort_order'=>8],
        ];

        foreach ($speakers as $s) {
            Speaker::firstOrCreate(['name' => $s['name']], $s);
        }
    }
}
