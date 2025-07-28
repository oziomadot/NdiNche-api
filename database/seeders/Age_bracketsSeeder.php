<?php

namespace Database\Seeders;

use App\Models\AgeBracket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Age_bracketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = config('age_brackets.name');

        foreach($name as $name){
    AgeBracket::query()->updateOrCreate(['name'=> $name]);

        }
    }
}
