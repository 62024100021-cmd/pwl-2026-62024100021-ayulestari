<?php

namespace Database\Seeders;

use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class QueueSeeder extends Seeder
{
    /**
     * Membuat antrean untuk pendaftaran yang belum memilikinya.
     * Aman dijalankan berulang.
     */
    public function run(): void
    {
        $registrations = Registration::doesntHave('queue')
            ->orderBy('registration_date')
            ->orderBy('id')
            ->get();

        foreach ($registrations as $registration) {
            Queue::create([
                'registration_id' => $registration->id,
                'queue_date' => $registration->registration_date,
                'queue_number' => Queue::nextNumberFor($registration->registration_date),
                'status' => $registration->status,
            ]);
        }
    }
}