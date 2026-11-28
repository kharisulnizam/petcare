<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Animal extends Model
{
    public const TYPES = ['Kucing', 'Anjing'];

    public const GENDERS = ['Jantan', 'Betina'];

    public const STATUSES = ['tersedia', 'dalam proses adopsi', 'sudah diadopsi'];

    public const APPROVAL_PENDING = 'pending';

    public const APPROVAL_APPROVED = 'approved';

    public const APPROVAL_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'owner_id',
        'approval_status',
        'type',
        'breed',
        'age',
        'gender',
        'description',
        'vaccination_info',
        'adoption_reason',
        'rejection_reason',
        'photo',
        'status',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && preg_match('~^https?://~i', $this->photo) === 1) {
            return $this->photo;
        }

        if ($this->photo) {
            if (config('filesystems.disks.public.driver') === 'local') {
                return asset('storage/'.ltrim($this->photo, '/'));
            }

            return Storage::disk('public')->url($this->photo);
        }

        return $this->type === 'Kucing'
            ? 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=500'
            : 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=500';
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function scopeApprovedForCatalog(Builder $query): Builder
    {
        return $query->where('approval_status', self::APPROVAL_APPROVED);
    }

    public function getApprovalStatusLabelAttribute(): string
    {
        return match ($this->approval_status) {
            self::APPROVAL_PENDING => 'Menunggu Persetujuan',
            self::APPROVAL_APPROVED => 'Disetujui',
            self::APPROVAL_REJECTED => 'Ditolak',
            default => ucfirst((string) $this->approval_status),
        };
    }
}