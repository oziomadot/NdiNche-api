<?php

namespace Database\Seeders;

use App\Models\MaritalStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Marital_statussSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $name = config('marital_statuss.name');

        foreach($name as $name){
    MaritalStatus::query()->updateOrCreate(['name'=> $name]);

        }
    }
}
