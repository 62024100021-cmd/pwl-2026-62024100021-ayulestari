<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_id')
                  ->constrained('registrations')
                  ->cascadeOnDelete();

            $table->date('queue_date');
            $table->unsignedInteger('queue_number');
            $table->string('status')->default('waiting');

            $table->timestamps();

            // Satu pendaftaran hanya punya satu antrean
            $table->unique('registration_id');

            // Nomor antrean tidak boleh kembar pada tanggal yang sama
            $table->unique(['queue_date', 'queue_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};