<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Animal $animal): RedirectResponse
    {
        $changes = $request->user()->favorites()->toggle($animal->getKey());
        $message = $changes['attached']
            ? $animal->name.' ditambahkan ke favorit.'
            : $animal->name.' dihapus dari favorit.';

        return back()->with('success', $message);
    }
}