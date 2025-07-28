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
        Schema::create('in_distress_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onUpdate('cascade') -> onDelete('cascade');
            $table->string('relation_type'); // e.g., 'partner', 'siblings', etc.
            $table->unsignedBigInteger('relation_id');
            $table->unsignedTinyInteger('contact_index'); // 1, 2, or 3
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('in_distress_contacts');
    }
};
