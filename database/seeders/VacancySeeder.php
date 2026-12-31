<?php

namespace Database\Seeders;

use App\Models\JobVacancy;
use App\Models\Position;
use App\Models\User;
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

        $admin = User::first();
        if (! $admin) {
            return; // a vacancy must belong to an admin
        }

        foreach ($items as $title => $description) {
            $position = Position::where('title', $title)->first();

            if ($position) {
                JobVacancy::firstOrCreate(
                    ['position_id' => $position->position_id],
                    ['user_id' => $admin->user_id, 'description' => $description, 'posted_date' => today()]
                );
            }
        }
    }
}
