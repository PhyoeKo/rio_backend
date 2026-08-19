<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('btn3_label')->nullable()->default('Telegram');
            $table->string('btn3_telegram_id')->nullable();
            $table->boolean('btn3_enabled')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['btn3_label', 'btn3_telegram_id', 'btn3_enabled']);
        });
    }
};
