<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_scans', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('image_hash')->nullable()->index();
            $table->string('plate_number')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('confidence')->nullable();
            $table->string('address')->nullable();
            $table->string('speed')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->json('raw_response')->nullable();
            $table->string('status')->default('pending'); // pending, processed, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_scans');
    }
};
