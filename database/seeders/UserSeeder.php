<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123'),
            'active' => true,
            'is_admin' => true,
        ]);

        // User::create([
        //     'name' => 'guest',
        //     'email' => 'guest.yigis@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1, //CO
        // ]);

        /** @var Profile */
        $profile = User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'password' => bcrypt('123'),
            'active' => true,
            'is_admin' => false,
        ])->profile()->create();

        $profile->budget_periods()->createMany(
            collect(range(2, 1))
                ->map(fn ($v) => [
                    'from' => now()->subMonth($v),
                    'to' => now()->subMonth($v - 1),
                ])->toArray());
    }
}
