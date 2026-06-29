<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('photos')->insert([
            'profile_id' => 1,
            'path' => 'photos/fadeeva-01.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 1,
            'path' => 'photos/fadeeva-02.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 1,
            'path' => 'photos/fadeeva-03.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 1,
            'path' => 'photos/fadeeva-04.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 1,
            'path' => 'photos/fadeeva-05.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 2,
            'path' => 'photos/maximova-01.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 2,
            'path' => 'photos/maximova-02.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 2,
            'path' => 'photos/maximova-03.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 2,
            'path' => 'photos/maximova-04.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 2,
            'path' => 'photos/maximova-05.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 3,
            'path' => 'photos/efremov-01.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 3,
            'path' => 'photos/efremov-02.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 3,
            'path' => 'photos/efremov-03.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 3,
            'path' => 'photos/efremov-04.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 3,
            'path' => 'photos/efremov-05.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 4,
            'path' => 'photos/lavrova-01.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 4,
            'path' => 'photos/lavrova-02.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 4,
            'path' => 'photos/lavrova-03.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 4,
            'path' => 'photos/lavrova-04.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 4,
            'path' => 'photos/lavrova-05.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 5,
            'path' => 'photos/muxin.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 5,
            'path' => 'photos/muxin.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 5,
            'path' => 'photos/muxin.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 5,
            'path' => 'photos/muxin.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 5,
            'path' => 'photos/muxin.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 6,
            'path' => 'photos/shishkina.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 6,
            'path' => 'photos/shishkina.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 6,
            'path' => 'photos/shishkina.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 6,
            'path' => 'photos/shishkina.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 6,
            'path' => 'photos/shishkina.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 7,
            'path' => 'photos/chernih.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 7,
            'path' => 'photos/chernih.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 7,
            'path' => 'photos/chernih.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 7,
            'path' => 'photos/chernih.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 7,
            'path' => 'photos/chernih.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 8,
            'path' => 'photos/terehova.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 8,
            'path' => 'photos/terehova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 8,
            'path' => 'photos/terehova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 8,
            'path' => 'photos/terehova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 8,
            'path' => 'photos/terehova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 9,
            'path' => 'photos/ivanova.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 9,
            'path' => 'photos/ivanova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 9,
            'path' => 'photos/ivanova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 9,
            'path' => 'photos/ivanova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 9,
            'path' => 'photos/ivanova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 10,
            'path' => 'photos/andreev.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 10,
            'path' => 'photos/andreev.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 10,
            'path' => 'photos/andreev.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 10,
            'path' => 'photos/andreev.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 10,
            'path' => 'photos/andreev.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 11,
            'path' => 'photos/gurova.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 11,
            'path' => 'photos/gurova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 11,
            'path' => 'photos/gurova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 11,
            'path' => 'photos/gurova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 11,
            'path' => 'photos/gurova.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        //
        DB::table('photos')->insert([
            'profile_id' => 12,
            'path' => 'photos/cherkasov.jpg',
            'is_main' => 1,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 12,
            'path' => 'photos/cherkasov.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 12,
            'path' => 'photos/cherkasov.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 12,
            'path' => 'photos/cherkasov.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('photos')->insert([
            'profile_id' => 12,
            'path' => 'photos/cherkasov.jpg',
            'is_main' => 0,
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);

    }
}
