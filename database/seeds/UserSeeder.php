<?php

use App\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        Role::create([
            'name' => 'user',
            'guard_name' => 'web'
        ]);

        $admin = User::create([
            'username'      => 'admin',
            'password'  => bcrypt('admin'),
        ]);
        $admin->assignRole('admin');
        $admin = User::create([
            'username'      => 'user',
            'password'  => bcrypt('user'),
        ]);
        $admin->assignRole('user');
    }

}
