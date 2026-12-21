<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activeStatus = Status::firstOrCreate(
            ['type' => 'active'],
            ['title' => 'Active', 'colour_code' => '#0eda4bff']
        );

        DB::transaction(function () use ($activeStatus) {
            $user = User::firstOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Administrator',
                    'username' => 'admin',
                    'password' => Hash::make('admin@123'),
                    'status_id' => $activeStatus->id,
                    'image' => null,
                    'email_verified_at' => now(),
                ]
            );

            Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

            if (! $user->hasRole('admin')) {
                $user->assignRole('admin');
            }
        });
    }
}
