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
        Schema::create('personal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onUpdate('cascade') -> onDelete('cascade');
           $table->foreignId('marital_status_id')->constrained()->onUpdate('cascade') -> onDelete('cascade');
            $table->string('resident_address');
            $table->foreignId('state_id')->constrained()->onUpdate('cascade') -> onDelete('cascade');
            $table->foreignId('lga_id')->constrained()->onUpdate('cascade') -> onDelete('cascade');
            $table->string('pix');
            $table->string('video');
            $table->boolean('children')->default(false);
            $table->boolean('parents')->default(false);
            $table->boolean('siblings')->default(false);
            $table->string('govt_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_details');
    }
};
