<?php

namespace Database\Seeders;

use App\Models\JobVacancy;
use App\Models\Position;
use Illuminate\Database\Seeder;

// Sample vacancies. Change them to the store's real ones.
class VacancySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'Kasir' => 'Melayani pelanggan, menerima pembayaran, dan menjaga kerapian meja kasir.',
            'Petugas gudang' => 'Menerima barang, menghitung stok, dan menata rak.',
        ];

        foreach ($items as $title => $description) {
            $position = Position::where('title', $title)->first();

            if ($position) {
                JobVacancy::firstOrCreate(
                    ['position_id' => $position->id],
                    ['description' => $description, 'posted_date' => today()]
                );
            }
        }
    }
}
