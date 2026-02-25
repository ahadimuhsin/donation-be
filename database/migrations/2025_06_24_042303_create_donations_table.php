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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('invoice');
            // $table->unsignedInteger('donatur_id');
            $table->foreignId('donatur_id')->references('id')->on('donaturs')->onDelete('cascade');
            // $table->unsignedInteger('campaign_id');
            $table->foreignId('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
            $table->bigInteger('amount');
            $table->text('pray')->nullable();
            $table->string('snap_token')->nullable();
            $table->enum('status', ['pending', 'success', 'failed', 'expired'])
            ->default('pending');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
