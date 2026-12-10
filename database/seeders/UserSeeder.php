<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('1234567890');

        $users = [
            [
                'name' => 'Super Admin NusantaraXR',
                'email' => 'admin@nusantaraxr.id',
                'role' => 'super_admin',
            ],
            [
                'name' => 'Pengelola Konten XR',
                'email' => 'pengelola@nusantaraxr.id',
                'role' => 'destination_manager',
            ],
            [
                'name' => 'Petugas Loket & E-Ticket',
                'email' => 'loket@nusantaraxr.id',
                'role' => 'ticket_officer',
            ],
            [
                'name' => 'Wisatawan Nusantara',
                'email' => 'wisatawan@nusantaraxr.id',
                'role' => 'visitor',
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'role' => $u['role'],
                    'password' => $password,
                ]
            );
        }
    }
}
