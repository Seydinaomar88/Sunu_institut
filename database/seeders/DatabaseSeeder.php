<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

      \DB::table('roles')->delete();
      \DB::table('users')->delete();
      $user1 = User::create([
        'name' => 'Admin',
        'email' => 'admin@exam.com',
        'password' => bcrypt('passer123'),
        'email_verified_at' => now(),
      ]);
      User::create([
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => bcrypt('passer123'),
        'email_verified_at' => now(),
      ]);
      $role = Role::create(['name' => 'Admin']);
        $user1->assignRole($role);
    }
}
