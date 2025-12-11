<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     */
    public function up(): void
    {
        // Membuat tabel pivot Many-to-Many untuk Work Order dan Teknisi
        Schema::create('workorder_technician', function (Blueprint $table) {
            $table->id();

            // Kolom work_order_id (STRING): Dicocokkan dengan work_orders.id (STRING Primary Key)
            $table->string('work_order_id'); 
            
            // Kolom technician_id (BIGINT): Merujuk ke users.id (BIGINT Primary Key)
            $table->foreignId('technician_id')
                ->constrained('users') // Otomatis merujuk ke 'id' di tabel 'users'
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            // Definisi Foreign Key work_order_id
            $table->foreign('work_order_id')
                ->references('id')
                ->on('work_orders')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            // Constraint unik untuk memastikan pasangan Work Order dan Teknisi tidak ganda
            $table->unique(['work_order_id', 'technician_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // **LOGIKA PENTING UNTUK MENGHINDARI EROR 'ALREADY EXISTS' SAAT ROLLBACK/FRESH**
        // Jika Anda melakukan rollback, tabel ini akan dihapus.
        Schema::dropIfExists('work_order_technician');
    }
};