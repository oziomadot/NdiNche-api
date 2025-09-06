<?php

namespace Database\Seeders;

use App\Models\Duty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DutiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $name = config('duties.name');

        foreach($name as $name){
    Duty::query()->updateOrCreate(['name'=> $name]);

        }
    }
}
