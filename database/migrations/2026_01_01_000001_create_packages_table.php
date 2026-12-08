<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['camping_ground', 'outbound_gathering']);
            $table->text('description');
            $table->json('facilities')->nullable();
            $table->unsignedBigInteger('price');
            $table->string('duration', 100);
            $table->unsignedInteger('min_capacity')->default(1);
            $table->unsignedInteger('max_capacity')->default(4);
            $table->string('check_in_time', 30)->default('14:00 WIB');
            $table->string('check_out_time', 30)->default('12:00 WIB');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
