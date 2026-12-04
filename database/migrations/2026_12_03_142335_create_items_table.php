
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            // Pemilik barang
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Kategori barang
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Informasi barang
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('condition', ['new', 'good', 'fair']);

            // Harga penyewaan
            $table->unsignedBigInteger('price_per_day');
            $table->unsignedBigInteger('deposit_amount')->default(0);

            // Lokasi pengambilan barang
            $table->text('pickup_location');

            // Status barang
            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
