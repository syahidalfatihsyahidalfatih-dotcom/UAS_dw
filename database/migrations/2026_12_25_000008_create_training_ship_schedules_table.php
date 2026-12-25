<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_ship_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maritime_course_id')->index()->constrained()->cascadeOnDelete();
            $table->string('ship_name');
            $table->string('departure_port');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('capacity')->default(0);
            $table->string('status', 20)->default('dijadwalkan');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['start_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_ship_schedules');
    }
};
