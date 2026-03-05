<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Consultant;
use App\Models\Client;
use App\Models\PortalLink;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        // Create consultants
        $consultant1 = Consultant::create([
            'name'=>'Иван Петров',
            'phone'=>'0888123456',
            'email'=>'ivan@fpg.bg',
            'status'=>'active'
        ]);

        $consultant2 = Consultant::create([
            'name'=>'Мария Иванова',
            'phone'=>'0888987654',
            'email'=>'maria@fpg.bg',
            'status'=>'active'
        ]);

        // Create clients
        Client::create([
            'name'=>'Румен Иванов',
            'egn'=>'7501011234',
            'phone'=>'0888111111',
            'email'=>'rumen@test.bg',
            'status'=>'active',
            'consultant_id'=>$consultant1->id
        ]);

        Client::create([
            'name'=>'Стоян Петров',
            'egn'=>'8002025678',
            'phone'=>'0888222222',
            'email'=>'stoyan@test.bg',
            'status'=>'active',
            'consultant_id'=>$consultant1->id
        ]);

        // Create links
        PortalLink::create([
            'name'=>'FPG Акаунт',
            'url'=>'https://fpg.bg/account',
            'category'=>'FPG',
            'icon'=>'🏢',
            'order'=>1
        ]);

        PortalLink::create([
            'name'=>'СИРМА',
            'url'=>'https://sirma.bg',
            'category'=>'Партньори',
            'icon'=>'📊',
            'order'=>2
        ]);

        PortalLink::create([
            'name'=>'УНИКА',
            'url'=>'https://unica.bg',
            'category'=>'ЗК Портали',
            'icon'=>'🛡',
            'order'=>1
        ]);

        PortalLink::create([
            'name'=>'ДЗИ',
            'url'=>'https://dzi.bg',
            'category'=>'ЗК Портали',
            'icon'=>'🛡',
            'order'=>2
        ]);
    }
}
