<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        // Supaya aman dijalankan ulang: lewati kalau data sudah ada
        if (Registration::count() > 0) {
            $this->command->warn('Data pendaftaran sudah ada, seeder dilewati.');
            return;
        }

        $patientIds = Patient::orderBy('id')->pluck('id')->all();
        $doctorIds  = Doctor::orderBy('id')->pluck('id')->all();

        if (empty($patientIds) || empty($doctorIds)) {
            $this->command->warn('Isi data pasien dan dokter terlebih dahulu.');
            return;
        }

        $complaints = [
            'Demam dan batuk',
            'Sakit kepala',
            'Nyeri perut',
            'Sakit gigi',
            'Pemeriksaan rutin',
            'Mata merah dan perih',
            'Nyeri sendi',
            'Alergi kulit',
        ];

        // Status sesuai alur kerja: waiting, in_progress, completed, cancelled
        $statuses = ['waiting', 'completed', 'completed', 'cancelled', 'waiting'];

        for ($i = 0; $i < 32; $i++) {
            Registration::create([
                'patient_id' => $patientIds[$i % count($patientIds)],
                'doctor_id' => $doctorIds[($i + intdiv($i, 4)) % count($doctorIds)],
                'registration_date' => now()->subDays($i % 20)->toDateString(),
                'complaint' => $i % 7 === 0 ? null : $complaints[$i % count($complaints)],
                'status' => $statuses[$i % count($statuses)],
            ]);
        }
    }
}