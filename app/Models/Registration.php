<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    /**
     * Status resmi pendaftaran: kode di database => nama tampilan.
     */
    public const STATUSES = [
        'waiting' => 'Menunggu',
        'in_progress' => 'Sedang Diperiksa',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'registration_date',
        'complaint',
        'status',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }

    /**
     * Nama status yang ramah dibaca: $registration->status_label
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? (string) $this->status;
    }

    /**
     * Warna label status: $registration->status_badge
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'waiting' => 'warning',
            'in_progress' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}