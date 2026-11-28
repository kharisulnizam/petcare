<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdoptionRequestController extends Controller
{
    public function create(Animal $animal): View|RedirectResponse
    {
        if ($animal->approval_status !== Animal::APPROVAL_APPROVED || $animal->status !== 'tersedia') {
            return redirect()->route('animals.show', $animal)
                ->with('error', 'Hewan ini sudah tidak tersedia untuk pengajuan adopsi.');
        }

        return view('adoptions.create', compact('animal'));
    }

    public function store(Request $request, Animal $animal): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+()\s-]{8,30}$/'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'housing_type' => ['required', Rule::in(['rumah sendiri', 'kontrakan', 'kos', 'lainnya'])],
            'reason' => ['required', 'string', 'min:20', 'max:2000'],
        ]);

        $unavailable = DB::transaction(function () use ($request, $animal, $validated): bool {
            $lockedAnimal = Animal::query()->lockForUpdate()->findOrFail($animal->id);

            if ($lockedAnimal->approval_status !== Animal::APPROVAL_APPROVED || $lockedAnimal->status !== 'tersedia') {
                return true;
            }

            $alreadyRequested = AdoptionRequest::query()
                ->where('user_id', $request->user()->id)
                ->where('animal_id', $lockedAnimal->id)
                ->whereIn('status', ['Menunggu', 'pending', 'dalam proses'])
                ->exists();

            if ($alreadyRequested) {
                return true;
            }

            $request->user()->adoptionRequests()->create([
                ...$validated,
                'animal_id' => $lockedAnimal->id,
                'status' => 'Menunggu',
            ]);

            $lockedAnimal->update(['status' => 'dalam proses adopsi']);

            return false;
        });

        if ($unavailable) {
            return redirect()->route('animals.show', $animal)
                ->with('error', 'Hewan ini sudah tidak tersedia atau pengajuan sebelumnya masih aktif.');
        }

        return redirect()->route('user.adoptions.index')
            ->with('success', 'Pengajuan adopsi berhasil dikirim dengan status Menunggu.');
    }
}