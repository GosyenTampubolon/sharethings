
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Satu pembayaran untuk satu transaksi penyewaan
            $table->foreignId('rental_id')
                ->unique()
                ->constrained('rentals')
                ->restrictOnDelete();

            // Metode pembayaran
            $table->string('payment_method')->default('bank_transfer');

            // Jumlah pembayaran
            $table->unsignedBigInteger('amount');

            // Lokasi bukti transfer
            $table->string('payment_proof')->nullable();

            // Status pembayaran
            $table->enum('status', [
                'unpaid',
                'submitted',
                'verified',
                'rejected'
            ])->default('unpaid');

            // Admin yang melakukan verifikasi
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Waktu verifikasi
            $table->timestamp('verified_at')->nullable();

            // Alasan penolakan pembayaran
            $table->text('rejection_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
