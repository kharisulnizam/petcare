<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAnimalPostController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $allowedStatuses = [
            Animal::APPROVAL_PENDING,
            Animal::APPROVAL_APPROVED,
            Animal::APPROVAL_REJECTED,
        ];
        $status = is_string($status) && in_array($status, $allowedStatuses, true) ? $status : '';

        $posts = Animal::query()
            ->with('owner')
            ->whereNotNull('owner_id')
            ->when($status !== '', fn (Builder $query) => $query->where('approval_status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.animal-posts.persetujuan', compact('posts', 'status'));
    }

    public function update(Request $request, Animal $animal): RedirectResponse
    {
        abort_if($animal->owner_id === null, 404);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'rejection_reason' => ['nullable', 'required_if:decision,reject', 'string', 'min:5', 'max:2000'],
        ]);

        if ($animal->approval_status !== Animal::APPROVAL_PENDING) {
            throw ValidationException::withMessages([
                'decision' => 'Posting ini sudah ditinjau dan tidak dapat diproses kembali.',
            ]);
        }

        if ($validated['decision'] === 'approve') {
            $animal->update([
                'approval_status' => Animal::APPROVAL_APPROVED,
                'rejection_reason' => null,
            ]);

            return redirect()->route('admin.animal-posts.index')
                ->with('success', 'Posting hewan disetujui dan sekarang tampil di katalog.');
        }

        $animal->update([
            'approval_status' => Animal::APPROVAL_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.animal-posts.index')
            ->with('success', 'Posting hewan ditolak dan alasan telah dikirim kepada pemilik.');
    }
}