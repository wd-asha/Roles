<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Profile;

class FavoriteController extends Controller
{
    public function toggle(Profile $profile)
    {
        $user = auth()->user();

        if ($user->favoriteProfiles()->where('profile_id', $profile->id)->exists()) {
            $user->favoriteProfiles()->detach($profile->id);
            return back()->with('success', 'Анкета удалена из избранного');
        } else {
            $user->favoriteProfiles()->attach($profile->id);
            return back()->with('success', 'Анкета добавлена в избранное');
        }
    }

    public function index(Request $request)
    {
        $query = Profile::with('user', 'mainPhoto')
            ->where('status', 'approved');

        // Фильтр по стране
        $countries = Profile::whereNotNull('country')
            ->where('status', 'approved')
            ->distinct()
            ->orderBy('country')
            ->pluck('country');
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Фильтр по городу
        $towns = Profile::whereNotNull('town')
            ->where('status', 'approved')
            ->distinct()
            ->orderBy('town')
            ->pluck('town');
        if ($request->filled('town')) {
            $query->where('town', $request->town);
        }

        // Фильтр по возрасту
        $ageFrom = (int) $request->age_from;
        $ageTo   = (int) $request->age_to;

        if ($ageFrom && $ageTo && $ageFrom > $ageTo) {
            [$ageFrom, $ageTo] = [$ageTo, $ageFrom];
        }

        if ($request->filled('age_from') || $request->filled('age_to')) {
            $query->whereHas('user', function ($q) use ($request) {
                if ($request->filled('age_from')) {
                    $dateTo = Carbon::now()->subYears($request->age_from);
                    $q->where('birth_date', '<=', $dateTo);
                }
                if ($request->filled('age_to')) {
                    $dateFrom = Carbon::now()->subYears($request->age_to);
                    $q->where('birth_date', '>=', $dateFrom);
                }

            });
        }

        /* Фильтр по семейному положению */
        $materials = [
            'холост/холостая',
            'женат/замужем',
            'разведен/разведена',
        ];
        if ($request->filled('material')) {
            $query->where('material', $request->material);
        }

        /* Фильтр по полу */
        $genders = [
            'женский',
            'мужской',
        ];
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        /*$profiles = auth()->user()->favoriteProfiles()->with('user')->get();*/
        $profiles = auth()->user()
            ->favoriteProfiles()
            ->where('is_active', 1)
            ->with('user')
            ->get();
        return view('favorites.index',
            compact(
                'profiles',
                'countries',
                'materials',
                'genders',
                'towns'
            )
        );
    }
}
