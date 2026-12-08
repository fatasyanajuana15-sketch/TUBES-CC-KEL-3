<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);
        $this->call(ApplicantDemoSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@ruangrelawan.com'],
            [
                'name' => 'Administrator Ruang Relawan',
                'password' => bcrypt('Admin12345!'),
                'role' => 'admin',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'rian.ramadhan@email.com'],
            [
                'name' => 'Rian Ramadhan Kusuma',
                'password' => bcrypt('password123'),
                'role' => 'user',
                'created_at' => '2023-03-15 10:00:00',
            ]
        );

        $user->profilUser()->updateOrCreate([], [
            'tanggal_lahir' => '1997-10-05',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '+62 812-3456-7890',
            'preferensi_lokasi' => 'Kota Bandung, Jawa Barat',
            'alamat' => 'Jl. Bukit Pakar Barat No. 18, Dago Atas, Coblong, Kota Bandung',
        ]);
    }
}
