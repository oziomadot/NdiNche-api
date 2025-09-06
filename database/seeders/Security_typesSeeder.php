<?php

namespace Database\Seeders;

use App\Models\SecurityType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Security_typesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $name = config('security_types.name');

        foreach($name as $name){
    SecurityType::query()->updateOrCreate(['name'=> $name]);

        }
    }
}
