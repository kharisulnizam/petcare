<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionRequest extends Model
{
    public const WAITING_STATUSES = ['Menunggu', 'pending', 'dalam proses'];

    public const APPROVED_STATUSES = ['Disetujui', 'approved', 'accepted'];

    public const REJECTED_STATUSES = ['Ditolak', 'rejected'];

    protected $fillable = [
        'animal_id',
        'full_name',
        'phone',
        'address',
        'housing_type',
        'reason',
        'status',
        'admin_note',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match (strtolower($this->status)) {
            'menunggu', 'pending' => 'Menunggu',
            'disetujui', 'approved', 'accepted' => 'Disetujui',
            'ditolak', 'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}