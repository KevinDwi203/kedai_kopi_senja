<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StokDemoSeeder extends Seeder
{
    /**
     * Run the database seeds (alias untuk DemoSeeder).
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
