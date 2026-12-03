<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'Name' => 'Minecraft',
            'Description' => 'Jogo de blocos em um mundo aberto, onde você pode construir e explorar.',
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxUP66TKaCBUPt6zAh9jaOE33HIMCaMCLXO06NvgeB0YTPDOTc0j0rTTFx&s=10',
            'Cost' => 20.00,
            'owner_id' => 1,
            'category_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'Name' => 'CS2',
            'Description' => 'Jogo de tiro em primeira pessoa com jogabilidade aprimorada',
            'img' => 'https://cdn.egamersworld.com/cdn-cgi/image/width=690,quality=75,format=webp/uploads/blog/1696414021417.webp',
            'Cost' => 13.00,
            'owner_id' => 1,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'Name' => 'Sonic Unleashed',
            'Description' => 'Jogo de ação e aventura com Sonic',
            'img' => 'https://upload.wikimedia.org/wikipedia/pt/7/7c/Sonic_Unleashed_capa.png?utm_source=pt.wikipedia.org&utm_campaign=index&utm_content=original',
            'Cost' => 20.00,
            'owner_id' => 1,
            'category_id' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'Name' => 'Mario Kart',
            'Description' => 'Jogo de corrida com personagens famosos da nintendo',
            'img' => 'https://assets.nintendo.eu/image/private/f_auto,c_limit,w_1920,q_auto:low/tdoenmqedzdfrfpcpsdh',
            'Cost' => 30.00,
            'owner_id' => 1,
            'category_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
