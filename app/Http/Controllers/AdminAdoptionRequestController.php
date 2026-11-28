<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAdoptionRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) ? strtolower($status) : null;
        $statusGroups = [
            'menunggu' => AdoptionRequest::WAITING_STATUSES,
            'disetujui' => AdoptionRequest::APPROVED_STATUSES,
            'ditolak' => AdoptionRequest::REJECTED_STATUSES,
        ];

        $applications = AdoptionRequest::query()
            ->with(['animal', 'user'])
            ->when(isset($statusGroups[$status]), fn (Builder $query) => $query->whereIn('status', $statusGroups[$status]))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.adoptions.kelola_pengajuan', compact('applications', 'status'));
    }

    public function update(Request $request, int $adoptionRequest): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $adoptionRequest): void {
            $application = AdoptionRequest::query()->lockForUpdate()->findOrFail($adoptionRequest);
            $animal = Animal::query()->lockForUpdate()->findOrFail($application->animal_id);

            if (! in_array($application->status, AdoptionRequest::WAITING_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan ini sudah ditinjau dan tidak dapat diproses kembali.',
                ]);
            }

            if ($validated['decision'] === 'approve') {
                $anotherApprovedRequestExists = AdoptionRequest::query()
                    ->where('animal_id', $animal->id)
                    ->whereKeyNot($application->id)
                    ->whereIn('status', AdoptionRequest::APPROVED_STATUSES)
                    ->exists();

                if ($anotherApprovedRequestExists || $animal->status === 'sudah diadopsi') {
                    throw ValidationException::withMessages([
                        'decision' => 'Hewan ini sudah memiliki pengajuan yang disetujui.',
                    ]);
                }

                $application->status = 'Disetujui';
                $application->admin_note = $validated['admin_note'] ?? null;
                $application->save();

                AdoptionRequest::query()
                    ->where('animal_id', $animal->id)
                    ->whereKeyNot($application->id)
                    ->whereIn('status', AdoptionRequest::WAITING_STATUSES)
                    ->update([
                        'status' => 'Ditolak',
                        'admin_note' => 'Pengajuan ditutup karena hewan telah diadopsi melalui permohonan lain.',
                    ]);

                $animal->update(['status' => 'sudah diadopsi']);

                return;
            }

            $application->status = 'Ditolak';
            $application->admin_note = $validated['admin_note'] ?? null;
            $application->save();

            $hasApprovedRequest = AdoptionRequest::query()
                ->where('animal_id', $animal->id)
                ->whereIn('status', AdoptionRequest::APPROVED_STATUSES)
                ->exists();
            $hasWaitingRequest = AdoptionRequest::query()
                ->where('animal_id', $animal->id)
                ->whereIn('status', AdoptionRequest::WAITING_STATUSES)
                ->exists();

            if ($hasApprovedRequest || $animal->status === 'sudah diadopsi') {
                $animal->update(['status' => 'sudah diadopsi']);
            } elseif ($hasWaitingRequest) {
                $animal->update(['status' => 'dalam proses adopsi']);
            } else {
                $animal->update(['status' => 'tersedia']);
            }
        });

        $message = $validated['decision'] === 'approve'
            ? 'Pengajuan disetujui. Hewan ditandai sudah diadopsi.'
            : 'Pengajuan ditolak dan ketersediaan hewan telah diperbarui.';

        return redirect()->route('admin.adoptions.index')->with('success', $message);
    }
}