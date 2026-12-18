<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    protected $fillable = [
        'registration_id',
        'queue_date',
        'queue_number',
        'status',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Business logic: nomor antrean berikutnya untuk tanggal tertentu.
     * Dihitung dari nomor terbesar pada tanggal itu, lalu ditambah 1.
     */
    public static function nextNumberFor(string $date): int
    {
        $last = static::where('queue_date', $date)->max('queue_number');

        return ((int) $last) + 1;
    }
}