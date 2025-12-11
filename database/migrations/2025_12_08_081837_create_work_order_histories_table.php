<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('work_order_histories', function (Blueprint $table) {
            $table->id();
            
            // Kolom work_order_id HARUS bertipe STRING 
            // agar sesuai dengan work_orders.id
            $table->string('work_order_id')->index();

            $table->string('status')->nullable();
            $table->text('note')->nullable();
            
            // Gunakan foreignId karena merujuk ke users.id (BIGINT)
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();

            // Definisi Foreign Key work_order_id yang benar (sudah sesuai dengan tipe STRING di atas)
            $table->foreign('work_order_id')
                ->references('id')
                ->on('work_orders')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_order_histories');
    }
}