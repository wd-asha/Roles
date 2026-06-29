<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        //
        return view('welcome');
    }

    public function questionnaires(Request $request)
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

        if (auth()->check()) {
            $user = auth()->user();

            $blockedIds = \App\Models\UserBlock::where('blocker_id', $user->id)
                ->pluck('blocked_id');

            $blockedByIds = \App\Models\UserBlock::where('blocked_id', $user->id)
                ->pluck('blocker_id');

            $excludedIds = $blockedIds->merge($blockedByIds);

            $query->whereNotIn('user_id', $excludedIds);
        }

        $profiles = $query
            ->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        return view('questionnaires', compact(
            'profiles',
            'countries',
            'materials',
            'genders',
            'towns'
        ));
    }
}
