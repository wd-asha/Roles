<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* admin */
        DB::table('users')->insert([
            'name' => 'Администратор сайта',
            'email' => 'admin@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'is_admin' => 1,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* admin */
        DB::table('users')->insert([
            'name' => 'Администратор сайта',
            'email' => 'admin2@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'is_admin' => 1,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* admin */
        DB::table('users')->insert([
            'name' => 'Администратор сайта',
            'email' => 'admin3@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'is_admin' => 1,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);

        /* patient */
        DB::table('users')->insert([
            'name' => 'Мария',
            'birth_date' => '1980-01-01',
            'email' => 'fadeeva@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Вероника',
            'birth_date' => '1982-01-01',
            'email' => 'maximova@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Александр',
            'birth_date' => '1984-01-01',
            'email' => 'efremov@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Анастасия',
            'birth_date' => '1986-01-01',
            'email' => 'lavrova@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Федор',
            'birth_date' => '1988-01-01',
            'email' => 'muhin@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Виктория',
            'birth_date' => '1990-01-01',
            'email' => 'shishkina@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Мелания',
            'birth_date' => '1992-01-01',
            'email' => 'chernih@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Диана',
            'birth_date' => '1994-01-01',
            'email' => 'terehova@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Валентина',
            'birth_date' => '1996-01-01',
            'email' => 'ivanova@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Кирилл',
            'birth_date' => '1998-01-01',
            'email' => 'andreev@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Степан',
            'birth_date' => '2000-01-01',
            'email' => 'zavjalov@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Мирон',
            'birth_date' => '1992-01-01',
            'email' => 'novikov@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Анна',
            'birth_date' => '1993-01-01',
            'email' => 'gurova@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        /* patient */
        DB::table('users')->insert([
            'name' => 'Марк',
            'birth_date' => '1994-01-01',
            'email' => 'cherkasov@mail.ru',
            'password' => bcrypt('12345678'),
            'role' => 'patient',
            'is_admin' => 0,
            'email_verified_at' => now(),
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
    }
}
