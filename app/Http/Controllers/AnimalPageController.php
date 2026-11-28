<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimalPageController extends Controller
{
    public function show(Request $request, Animal $animal): View
    {
        abort_unless($animal->approval_status === Animal::APPROVAL_APPROVED, 404);

        $isFavorited = $request->user()?->favorites()->whereKey($animal->getKey())->exists() ?? false;

        return view('animals.show', compact('animal', 'isFavorited'));
    }
}