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
        Schema::create('system_api_configs', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->string('app_id');
            $table->string('aes_key')->default('');
            $table->string('sign_key')->default('');
            $table->tinyInteger('enable_status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_api_configs');
    }
};
