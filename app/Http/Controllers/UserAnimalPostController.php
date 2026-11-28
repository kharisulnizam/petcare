<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAnimalPostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $request->user()->animalPosts()->latest()->paginate(10);

        return view('user.animals.index', compact('posts'));
    }

    public function create(): View
    {
        return view('user.animals.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(Animal::TYPES)],
            'breed' => ['nullable', 'string', 'max:100'],
            'age' => ['required', 'string', 'max:50'],
            'gender' => ['required', Rule::in(Animal::GENDERS)],
            'description' => ['required', 'string', 'max:5000'],
            'vaccination_info' => ['nullable', 'string', 'max:2000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'adoption_reason' => ['required', 'string', 'min:20', 'max:2000'],
        ]);

        $photoPath = $request->file('photo')->store('animal-posts', 'public');

        if ($photoPath === false) {
            return back()->withInput()->withErrors([
                'photo' => 'Foto gagal disimpan. Periksa ruang penyimpanan lalu coba kembali.',
            ]);
        }

        $validated['photo'] = $photoPath;
        $validated['status'] = 'tersedia';
        $validated['approval_status'] = Animal::APPROVAL_PENDING;

        try {
            DB::transaction(fn () => $request->user()->animalPosts()->create($validated));
        } catch (QueryException $exception) {
            Storage::disk('public')->delete($photoPath);
            throw $exception;
        }

        return redirect()->route('user.animal-posts.index')
            ->with('success', 'Posting hewan berhasil dikirim dan menunggu persetujuan admin.');
    }
}