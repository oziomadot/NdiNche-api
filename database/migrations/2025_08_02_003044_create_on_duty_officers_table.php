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
        Schema::create('on_duty_officers', function (Blueprint $table) {
            $table->id();
             $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->timestamp('start_time')->nullable();
            $table->timestamp('stop_time')->nullable();
            $table->foreignId('duty_id')->constrained('duties')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('client')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('user')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('on_duty_officers');
    }
};
