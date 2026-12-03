<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0342_record', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->string('cohort_code');
            $table->unsignedInteger('seat_count')->default(0);
            $table->decimal('fee_balance', 12, 2)->default(0);
            $table->date('opened_on')->nullable();
            $table->dateTime('window_start')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0342_record');
    }
};
