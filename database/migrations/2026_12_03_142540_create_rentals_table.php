
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            // Barang yang disewa
            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            // Pengguna yang menyewa
            $table->foreignId('renter_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Pemilik barang
            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Periode penyewaan
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('duration_days');

            // Snapshot harga saat transaksi dibuat
            $table->unsignedBigInteger('price_per_day');
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('deposit_amount')->default(0);
            $table->unsignedBigInteger('total_amount');

            // Tujuan penyewaan
            $table->text('purpose')->nullable();

            // Status penyewaan
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
                'paid',
                'borrowed',
                'return_requested',
                'completed'
            ])->default('pending');

            // Catatan dari pemilik
            $table->text('owner_note')->nullable();

            // Waktu perubahan status
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('borrowed_at')->nullable();
            $table->timestamp('return_requested_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
