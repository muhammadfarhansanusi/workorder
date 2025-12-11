<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabel Utama: Work Orders
        Schema::create('work_orders', function (Blueprint $table) {
            // Custom ID: WO-2025-12-0001
            $table->string('id')->primary();

            // (Opsional) jika ingin punya kolom terpisah untuk custom_id
            $table->string('custom_id')->nullable();

            // Informasi Dasar
            $table->string('title');
            $table->text('description');

            // Kategori (diisi dari tabel settings)
            $table->string('category')->nullable();   // ← DITAMBAHKAN

            // Lead Technician (optional)
            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            // Prioritas
            $table->enum('priority', ['Low', 'Medium', 'High']);

            // Status Utama
            $table->enum('status', ['Open', 'In Progress', 'Done'])->default('Open');

            // Pending Status Request
            $table->enum('pending_status', ['Open', 'In Progress', 'Done'])->nullable();
            $table->text('status_note')->nullable();

            // Catatan Final Setelah Disetujui Admin
            $table->text('resolution_note')->nullable();

            // Teknisi yang meminta perubahan
            $table->foreignId('requested_by_technician')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            // Deadline
            $table->date('due_date');

            $table->timestamps();
        });

        // 2. Tabel Pivot: many-to-many teknisi
        Schema::create('work_order_technician', function (Blueprint $table) {
            $table->id();

            // Kolom work_order_id harus STRING agar sama seperti work_orders.id
            $table->string('work_order_id');
            $table->foreign('work_order_id')
                ->references('id')
                ->on('work_orders')
                ->onDelete('cascade');

            // Relasi ke users
            $table->foreignId('technician_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->unique(columns: ['work_order_id', 'technician_id']); // Hindari duplikat teknisi
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_order_technician');
        Schema::dropIfExists('work_orders');
    }
};
