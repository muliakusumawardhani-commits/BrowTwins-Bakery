
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id('id_pesanan');

            $table->string('kode_pesanan')->unique();

            $table->unsignedBigInteger('id_user');

            $table->dateTime('tanggal_pesanan');

            $table->date('tanggal_pickup');
            $table->string('batch');
            $table->string('jam_pickup');

            $table->decimal('total_harga', 12, 2);

            $table->string('status_pesanan')->default('pending');
            $table->string('metode_pembayaran')->nullable();

            $table->string('snap_token')->nullable();
            $table->string('midtrans_transaction_id')->nullable();

            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
