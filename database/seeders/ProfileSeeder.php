<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profiles')->insert([
            'user_id' => 4,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Дружба и общение: Поиск людей для общения, обмена опытом, совместного хобби, преодоления одиночества',
            'weight' => 82,
            'height' => 172,
            'children' => 'сын и дочь',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Москва',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 5,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений',
            'weight' => 81,
            'height' => 171,
            'children' => '3 сына',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Уфа',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 6,
            'status' => 'pending',
            'gender' => 'мужской',
            'reason' => 'Романтические отношения без обязательств: Поиск партнера для свиданий, приятного время провождения без планов на свадьбу',
            'weight' => 80,
            'height' => 170,
            'children' => 'дочь',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Челябинск',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 7,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Серьезные отношения и создание семьи: Поиск постоянного партнера, супруга/супруги для долгосрочного союза',
            'weight' => 79,
            'height' => 169,
            'children' => '2 дочери, 1 сын',
            'material' => 'разведен/разведена',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Самара',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 8,
            'is_active' => false,
            'status' => 'pending',
            'gender' => 'мужской',
            'reason' => 'Развлечение и поднятие самооценки: Получение внимания, лайков, комплиментов для уверенности в себе',
            'weight' => 78,
            'height' => 168,
            'children' => 'нет',
            'material' => 'разведен/разведена',
            'language' => 'русский',
            'country' => 'Беларусь',
            'town' => 'Минск',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 9,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Поиск спонсора/содержания: Поиск «папиков» или финансовой поддержки',
            'weight' => 67,
            'height' => 167,
            'children' => 'дочь',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Казахстан',
            'town' => 'Алматы',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 10,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Виртуальное общение: Переписка без цели реальной встречи',
            'weight' => 66,
            'height' => 166,
            'children' => '3 дочери',
            'material' => 'женат/замужем',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Курск',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 11,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Дружба и общение: Поиск людей для общения, обмена опытом, совместного хобби, преодоления одиночества',
            'weight' => 65,
            'height' => 165,
            'children' => 'сын и дочь',
            'material' => 'женат/замужем',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Новосибирск',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 12,
            'status' => 'pending',
            'gender' => 'женский',
            'reason' => 'Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений',
            'weight' => 64,
            'height' => 164,
            'children' => 'нет',
            'material' => 'женат/замужем',
            'language' => 'русский',
            'is_active' => false,
            'country' => 'Россия',
            'town' => 'Казань',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 13,
            'status' => 'pending',
            'is_active' => false,
            'gender' => 'мужской',
            'reason' => 'Романтические отношения без обязательств: Поиск партнера для свиданий, приятного время провождения без планов на свадьбу',
            'weight' => 83,
            'height' => 173,
            'children' => 'сын',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'country' => 'Россия',
            'town' => 'Омск',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 16,
            'status' => 'pending',
            'is_active' => false,
            'gender' => 'женский',
            'reason' => 'Серьезные отношения и создание семьи: Поиск постоянного партнера, супруга/супруги для долгосрочного союза',
            'weight' => 85,
            'height' => 175,
            'children' => 'сын и дочь',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'country' => 'Россия',
            'town' => 'Тула',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);
        DB::table('profiles')->insert([
            'user_id' => 17,
            'status' => 'pending',
            'is_active' => false,
            'gender' => 'мужской',
            'reason' => 'Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений',
            'weight' => 87,
            'height' => 178,
            'children' => 'нет',
            'material' => 'холост/холостая',
            'language' => 'русский',
            'country' => 'Россия',
            'town' => 'Пермь',
            'created_at' => Now(),
            'updated_at' => Now(),
        ]);


    }
}
