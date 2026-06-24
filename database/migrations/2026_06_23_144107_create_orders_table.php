<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();  //id
            $table->integer('table_no');     // 桌號
            $table->time('order_time'); //時間
            $table->integer('people');        // 人數
            $table->string('status');       // 狀態
            $table->integer('total_price');   // 總金額
            $table->timestamps();  //原本的玩意兒
        });
    }


    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
