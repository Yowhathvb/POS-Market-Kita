<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!User::where('role', 'admin_root')->exists()) {
            User::firstOrCreate(
                ['email' => 'adminroot@posmarket.com'],
                [
                    'id_users' => 'POS-ROOT0001',
                    'nama' => 'Admin Root POS Market',
                    'username' => 'adminroot',
                    'password' => Hash::make('adminroot123'),
                    'role' => 'admin_root',
                    'key' => null,
                    'value' => [
                        'phone' => '081234567890',
                        'branch' => 'Headquarters Jakarta',
                        'permissions' => ['root', 'all'],
                    ],
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        User::where('email', 'adminroot@posmarket.com')
            ->where('role', 'admin_root')
            ->delete();
    }
};
