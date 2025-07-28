<?php

namespace Database\Seeders;

use App\Models\Lga;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LgasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $nameData = include(config_path('lgas.php'));

        foreach($nameData as $name){
        foreach($name['name'] as $lgaName){
    Lga::updateOrCreate([
        'name' => $lgaName,
            'state_id' => $name['state_id'],
            'created_at' => now(),
            'updated_at' => now(),
    ]);

        }
    }
}
}
