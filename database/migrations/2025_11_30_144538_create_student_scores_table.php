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
        Schema::create('student_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('termin_id')->constrained()->cascadeOnDelete();
            //mid
            $table->string('mid_listening_score')->nullable();
            $table->string('mid_vocabulary_score')->nullable();
            $table->string('mid_grammar_score')->nullable();
            $table->string('mid_reading_score')->nullable();
            $table->string('mid_writing_score')->nullable();
            $table->string('mid_overall_score');
            //promotion
            $table->string('pmt_speaking_score')->nullable();
            $table->string('pmt_listening_score')->nullable();
            $table->string('pmt_vocabulary_score')->nullable();
            $table->string('pmt_grammar_score')->nullable();
            $table->string('pmt_reading_score')->nullable();
            $table->string('pmt_writing_score')->nullable();
            $table->string('pmt_overall_score');
            $table->string('ptc_score')->nullable(); //participation
            $table->string('fm_score')->nullable(); //flipped material
            $table->string('att_score')->nullable(); //attendance
            $table->string('score');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_scores');
    }
};
