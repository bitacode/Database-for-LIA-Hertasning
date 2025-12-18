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
        Schema::create('registrants', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->enum('level', ['SD', 'SMP', 'SMA', 'Mahasiswa', 'Lulus/Karyawan']);
            $table->string('contact_number');
            $table->string('email')->nullable();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->date('registration_date');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrants');
    }
};
