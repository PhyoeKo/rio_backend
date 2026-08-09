<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('btn1_label')->nullable()->default('SBOTOP အကောင့်ဖွင့်ရန်');
            $table->string('btn1_url')->nullable()->default('https://thesbo.live/footballinburmaMM');
            $table->boolean('btn1_enabled')->default(true);
            $table->string('btn2_label')->nullable()->default('မုန့်ဖိုးပေးရန်');
            $table->string('btn2_url')->nullable()->default('https://motephoe.com/live/nolan2026');
            $table->boolean('btn2_enabled')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'btn1_label',
                'btn1_url',
                'btn1_enabled',
                'btn2_label',
                'btn2_url',
                'btn2_enabled'
            ]);
        });
    }
};
