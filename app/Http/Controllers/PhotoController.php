<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Http\Requests\StorePhotoRequest;
use App\Http\Requests\UpdatePhotoRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePhotoRequest $request)
    {
        $user = auth()->user();
        $profile = $user->profile;
        if (!$profile) {
            return redirect()->back()->with('error', 'Профиль не найден');
        }
        $photos = $request->file('photos');
        if ($profile->photos()->count() + count($photos) > 5) { // максимум 5 фото, без дефолтного
            return redirect()->back()->with('error', 'Превышено максимальное количество фото (5)');
        }

        try {
            // если есть дефолтное фото
            $defaultPhoto = $profile->photos()->where('is_main', true)->first();
            // удаляем только, если это дефолтное фото
            if ($defaultPhoto && $defaultPhoto->path === 'defaults/avatar.png') {
                $defaultPhoto->delete();
            }

            foreach ($photos as $photo) {
                // Генерируем уникальное имя файла
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                // Сохраняем в storage/app/public/photos
                $path = $photo->storeAs('photos', $filename, 'public');
                // Создаём запись в БД
                $profile->photos()->create([
                    'path' => $path,
                    'is_main' => false,
                ]);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ошибка при загрузке фото: ' . $e->getMessage());
        }
        return redirect()->back()->with('success', 'Фото успешно загружены');
    }

    /**
     * Display the specified resource.
     */
    public function show(Photo $photo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Photo $photo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePhotoRequest $request, Photo $photo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Photo $photo)
    {
        $profileId = $photo->profile_id;

        // удаляем файл
        \Storage::disk('public')->delete($photo->path);

        // удаляем запись
        $photo->delete();

        // если фото больше нет — создаём дефолтное
        if (!Photo::where('profile_id', $profileId)->exists()) {
            Photo::create([
                'profile_id' => $profileId,
                'path' => 'defaults/avatar.png',
                'is_default' => true,
            ]);
        }

        return back()->with('success', 'Фото удалено');
    }

    public function setMain(Photo $photo)
    {
        $user = auth()->user();

        // Проверка доступа
        if ($photo->profile->user_id !== $user->id) {
            abort(403);
        }

        $profile = $photo->profile;

        DB::transaction(function () use ($profile, $photo) {
            // Сбрасываем все главные
            $profile->photos()->update(['is_main' => false]);

            // Делаем выбранное главным
            $photo->update(['is_main' => true]);
        });

        return back()->with('success', 'Главное фото обновлено');
    }

}
