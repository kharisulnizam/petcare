<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function landing(): View
    {
        return view('landing');
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = (string) $request->query('type', '');
        $gender = (string) $request->query('gender', '');

        $animals = Animal::query()
            ->approvedForCatalog()
           ->whereIn('status', [
    'tersedia',
    'dalam proses adopsi',
    'sudah diadopsi',
])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            }))
            ->when(in_array($type, Animal::TYPES, true), fn ($query) => $query->where('type', $type))
            ->when(in_array($gender, Animal::GENDERS, true), fn ($query) => $query->where('gender', $gender))
            ->latest()
            ->limit(8)
            ->get();

        return view('catalog', compact('animals', 'search', 'type', 'gender'));
    }
}