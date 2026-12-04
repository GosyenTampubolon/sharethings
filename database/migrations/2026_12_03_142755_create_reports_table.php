
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Pengguna yang membuat laporan
            $table->foreignId('reporter_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Pengguna yang dilaporkan
            $table->foreignId('reported_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Barang yang dilaporkan (opsional)
            $table->foreignId('item_id')
                ->nullable()
                ->constrained('items')
                ->restrictOnDelete();

            // Alasan dan penjelasan laporan
            $table->string('reason');
            $table->text('description');

            // Status penanganan laporan
            $table->enum('status', [
                'pending',
                'reviewed',
                'resolved'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
