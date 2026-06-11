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
    Schema::create('admissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        $table->foreignId('bed_id')->constrained()->onDelete('cascade');
        $table->dateTime('admitted_at');
        $table->dateTime('discharged_at')->nullable();
        $table->text('admission_reason')->nullable();
        $table->text('discharge_summary')->nullable();
        $table->enum('status', ['admitted', 'discharged'])->default('admitted');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
