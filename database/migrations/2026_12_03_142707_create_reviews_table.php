
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Transaksi penyewaan
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->restrictOnDelete();

            // Pengguna yang memberikan ulasan
            $table->foreignId('reviewer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Pengguna yang menerima ulasan
            $table->foreignId('reviewed_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nilai penilaian 1 sampai 5
            $table->unsignedTinyInteger('rating');

            // Komentar
            $table->text('comment')->nullable();

            $table->timestamps();

            // Satu pengguna hanya boleh memberikan
            // satu ulasan untuk satu transaksi
            $table->unique(['rental_id', 'reviewer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
