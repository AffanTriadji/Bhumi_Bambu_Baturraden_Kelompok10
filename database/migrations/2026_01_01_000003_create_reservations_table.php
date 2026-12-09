<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->string('ticket_code', 30)->unique()->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('tent_id')->nullable()->constrained('tents')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 25);
            $table->date('check_in_date');
            $table->unsignedTinyInteger('duration_nights')->default(1);
            $table->date('check_out_date')->nullable();
            $table->unsignedInteger('guest_count');
            $table->unsignedBigInteger('total_price');
            $table->enum('payment_scheme', ['dp_50', 'lunas_100'])->default('dp_50');
            $table->unsignedBigInteger('amount_paid')->default(0);
            $table->unsignedBigInteger('remaining_balance')->default(0);
            $table->enum('status', [
                'menunggu_verifikasi',
                'disetujui',
                'ditolak',
                'check_in',
                'check_out',
            ])->default('menunggu_verifikasi');
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
