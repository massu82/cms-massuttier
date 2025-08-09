<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = env('ADMIN_EMAIL', 'andres@m-studio.com.mx');
        $password = env('ADMIN_PASSWORD', 'delDuero1');

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Admin', 'password' => Hash::make($password)]
        );

        // Si agregas un campo is_admin en users (boolean)
        if (Schema::hasColumn('users', 'is_admin')) {
            $user->is_admin = true;
            $user->save();
        }
    }
}
