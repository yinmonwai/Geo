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
        // User::create([
        //     'name' => 'Daw Phyo Phyo Swe (SO)',
        //     'email' => 'so_dpps@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'U Thurein Naing (SO)',
        //     'email' => 'so_utn@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'Daw Thae Ou Ou Khin (SO)',
        //     'email' => 'so_dtook@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'Daw May Thu Aung (DSO)',
        //     'email' => 'dso_dmta@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'U Si Thu (DSO)',
        //     'email' => 'dso_ust@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'U Than Zaw Aung (DSO)',
        //     'email' => 'dso_utza@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'Daw Thaw Dar Win (AD)',
        //     'email' => 'ad_dtdw@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'Daw Swe Swe Win (DD)',
        //     'email' => 'dd_dssw@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        // User::create([
        //     'name' => 'U Myo Khaing Oo (Director)',
        //     'email' => 'director@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 2,
        // ]);


        // User::create([
        //     'name' => 'guest',
        //     'email' => 'guest.yigis@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 3, //guest
        // ]);

        // /** @var Profile */
        // $profile = User::create([
        //     'name' => 'user',
        //     'email' => 'user@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => false,
        // ])->profile()->create();

        // $profile->budget_periods()->createMany(
        //     collect(range(2, 1))
        //         ->map(fn ($v) => [
        //             'from' => now()->subMonth($v),
        //             'to' => now()->subMonth($v - 1),
        //         ])->toArray());

        // User::create([
        //     'name' => 'Daw Moe Moe Swe (SO)',
        //     'email' => 'so_dmms@gmail.com',
        //     'password' => bcrypt('123'),
        //     'active' => true,
        //     'is_admin' => true,
        //     'admin_type_id' => 1,
        // ]);

        User::where('email', 'so_dpps@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'so_utn@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'dso_dmta@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'dso_ust@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'dso_utza@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'ad_dtdw@gmail.com')->update(['admin_type_id' => 4]);
        User::where('email', 'dd_dssw@gmail.com')->update(['admin_type_id' => 1]);
        User::where('email', 'director@gmail.com')->update(['admin_type_id' => 2]);
        User::where('email', 'so_dmms@gmail.com')->update(['admin_type_id' => 5]);
    }

}
