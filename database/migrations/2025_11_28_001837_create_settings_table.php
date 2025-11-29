<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('ar_address');
            $table->string('en_address');
            $table->string('phone');
            $table->string('email');
            $table->string('facebook_url');
            $table->string('instagram_url');
            $table->longText('ar_about_us');
            $table->longText('en_about_us');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
