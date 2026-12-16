<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' => 'admin123',
            ],
            [
                'name' => 'arva',
                'email' => 'arva@gmail.com',
                'role' => 'customer',
                'password' => 'arva123',
            ],
            [
                'name' => 'apa',
                'email' => 'apa@gmail.com',
                'role' => 'courier',
                'password' => 'apa123',
            ],
            [
                'name' => 'kurir',
                'email' => 'kurir@gmail.com',
                'role' => 'courier',
                'password' => 'kurir123',
            ],
            [
                'name' => 'kurir2',
                'email' => 'kurir2@gmail.com',
                'role' => 'courier',
                'password' => 'kurir123',
            ],
        ];

        foreach ($users as $data) {

            // Cari user berdasarkan email.
            $user = User::where('email', $data['email'])->first();

            // Jika belum ada, buat instance baru.
            if (!$user) {
                $user = new User();
                $user->email = $data['email'];
                $user->name = $data['name'];
                $user->role = $data['role'];
                $user->password = Hash::make($data['password']);

                $user->save();

                $this->command->info(
                    "User {$data['email']} berhasil dibuat."
                );
            } else {
                // User sudah tersedia, tidak mengubah datanya.
                $this->command->info(
                    "User {$data['email']} sudah tersedia, dilewati."
                );
            }
        }
    }
}
