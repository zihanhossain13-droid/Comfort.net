<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates/updates a single local dev admin account so you can reach
     * /admin. This is a development convenience, not a production secret —
     * change this password (or delete this seeder call) before deploying.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cmft.test'],
            [
                'name' => 'CMFT Admin',
                'password' => 'change-this-password',
                'is_admin' => true,
            ]
        );
    }
}
