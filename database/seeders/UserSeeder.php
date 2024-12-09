<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::where('is_admin', true)->delete();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name', 'email', 'password', 'active', 'is_admin', 'admin_type_id'];

        $items = [
            [1, 'Daw Thaw Dar Win (AD)', 'ad_dtdw@gmail.com', bcrypt('123'), 1, 1, null],
            [98, 'Guest', 'guest.yigis@gmail.com', bcrypt('123'), 1, 1, null],
            [109, 'U Myo Khaing Oo (Director)', 'director@gmail.com', bcrypt('123'), 1, 1, null],
            [137, 'Daw Phyo Phyo Swe (SO)', 'so_dpps@gmail.com', bcrypt('123'), 1, 1, null],
            [138, 'U Thurein Naing (SO)', 'so_utn@gmail.com', bcrypt('123'), 1, 1, null],
            [139, 'Daw Thae Ou Ou Khin (SO)', 'so_dtook@gmail.com', bcrypt('123'), 1, 1, null],
            [140, 'Daw May Thu Aung (DSO)', 'dso_dmta@gmail.com', bcrypt('123'), 1, 1, null],
            [141, 'U Si Thu (DSO)', 'dso_ust@gmail.com', bcrypt('123'), 1, 1, null],
            [142, 'U Than Zaw Aung (DSO)', 'dso_utza@gmail.com', bcrypt('123'), 1, 1, null],
            [143, 'Daw Swe Swe Win (DD)', 'dd_dssw@gmail.com', bcrypt('123'), 1, 1, null],
            [385, 'Daw Moe Moe Swe (SO)', 'so_dmms@gmail.com', bcrypt('123'), 1, 1, null],
        ];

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

        foreach ($items as $item) {
            User::create(array_combine($columns, $item));
        }

        User::where('email', 'so_dpps@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'so_utn@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'so_dmms@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'so_dtook@gmail.com')->update(['admin_type_id' => 5]);
        User::where('email', 'dso_dmta@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'dso_ust@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'dso_utza@gmail.com')->update(['admin_type_id' => 6]);
        User::where('email', 'ad_dtdw@gmail.com')->update(['admin_type_id' => 4]);
        User::where('email', 'dd_dssw@gmail.com')->update(['admin_type_id' => 1]);
        User::where('email', 'director@gmail.com')->update(['admin_type_id' => 2]);
        User::where('email', 'guest.yigis@gmail.com')->update(['admin_type_id' => 3]);
    }
}
