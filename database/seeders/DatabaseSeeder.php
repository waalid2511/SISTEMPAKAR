<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FactSeeder::class,
            HypothesisSeeder::class,
            RuleSeeder::class,
        ]);
    }
}
