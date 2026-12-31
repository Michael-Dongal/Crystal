<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

// Sample positions. Change them to the store's real ones.
class PositionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kasir', 'Petugas gudang', 'Pramuniaga'] as $title) {
            Position::firstOrCreate(['title' => $title], ['base_salary' => 0]);
        }
    }
}
