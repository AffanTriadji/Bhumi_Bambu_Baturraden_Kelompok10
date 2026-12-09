<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tents', function (Blueprint $table) {
            $table->id();
            $table->string('tent_number', 20)->unique();
            $table->string('name');
            $table->unsignedInteger('capacity')->default(4);
            $table->enum('status', ['kosong', 'penuh', 'maintenance'])->default('kosong');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tents');
    }
};