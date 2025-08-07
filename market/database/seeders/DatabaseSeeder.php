<?php

namespace Database\Seeders;

use App\Enums\Role\RoleEnum;
use App\Models\User;
use App\Models\Role;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $user = [
            'name' => 'user',
            'email' => 'user@mail.ru',
            'password' => Hash::make('123')
        ];

        $user = User::firstOrCreate([
            'email' => $user['email']
        ], $user);

        $role = Role::firstOrCreate(['title'=> RoleEnum::ADMIN->value]);

        //Привязывает роль к пользователю, заменяя все текущие роли этой новой.
        //sync() очищает все текущие связи в pivot-таблице (например, role_user) и добавляет только указанную ($role->id).
        $user->roles()->sync($role->id);
    }

}
