<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function index(Request $request): View
    {
        $animals = Animal::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->query('search'));
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('breed', 'like', "%{$search}%");
                });
            })
            ->when(in_array($request->query('type'), Animal::TYPES, true), fn ($query) => $query->where('type', $request->query('type')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.animals.index', compact('animals'));
    }

    public function create(): View
    {
        return view('admin.animals.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('animals', 'public');
        }

        Animal::create($validated);

        return redirect()->route('admin.animals.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Animal $hewan): View
    {
        return view('admin.animals.edit', ['animal' => $hewan]);
    }

    public function update(Request $request, Animal $hewan): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('animals', 'public');
            if ($hewan->photo) {
                Storage::disk('public')->delete($hewan->photo);
            }
        }

        $hewan->update($validated);

        return redirect()->route('admin.animals.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Animal $hewan): RedirectResponse
    {
        if ($hewan->photo) {
            Storage::disk('public')->delete($hewan->photo);
        }

        $hewan->delete();

        return redirect()->route('admin.animals.index')->with('success', 'Data hewan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(Animal::TYPES)],
            'breed' => ['nullable', 'string', 'max:100'],
            'age' => ['required', 'string', 'max:50'],
            'gender' => ['required', Rule::in(Animal::GENDERS)],
            'description' => ['required', 'string', 'max:5000'],
            'vaccination_info' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'status' => ['required', Rule::in(Animal::STATUSES)],
        ];
    }
}